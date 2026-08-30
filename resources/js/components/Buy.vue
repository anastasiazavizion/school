```vue
<script setup>
import {
    ref,
    computed,
    onMounted,
    onBeforeUnmount,
    nextTick
} from 'vue'

import { loadStripe } from '@stripe/stripe-js'
import axios from 'axios'


/*
|--------------------------------------------------------------------------
| Stripe
|--------------------------------------------------------------------------
*/

const stripe = ref(null)
const elements = ref(null)
const paymentElement = ref(null)

/*
|--------------------------------------------------------------------------
| DOM reference
|--------------------------------------------------------------------------
*/

const paymentElementContainer = ref(null)


/*
|--------------------------------------------------------------------------
| Packages
|--------------------------------------------------------------------------
*/

const packages = ref([])
const selectedPackageId = ref(null)


/*
|--------------------------------------------------------------------------
| UI state
|--------------------------------------------------------------------------
*/

const loadingPackages = ref(false)
const creatingPayment = ref(false)
const processingPayment = ref(false)

const paymentStarted = ref(false)

const error = ref('')


/*
|--------------------------------------------------------------------------
| Selected package
|--------------------------------------------------------------------------
*/

const selectedPackage = computed(() => {

    return packages.value.find(
        pkg => pkg.id === selectedPackageId.value
    )
})


const selectedPackagePrice = computed(() => {

    return selectedPackage.value?.price ?? null
})


/*
|--------------------------------------------------------------------------
| Fetch packages
|--------------------------------------------------------------------------
*/

const fetchPackages = async () => {

    loadingPackages.value = true
    error.value = ''

    try {

        const response = await axios.get(
            '/api/packages'
        )

        packages.value = response.data

        /*
         * Select first package by default
         */

        if (packages.value.length > 0) {

            selectedPackageId.value =
                packages.value[0].id
        }

    } catch (err) {

        console.error(err)

        error.value =
            err.response?.data?.message ||
            'Could not load packages.'

    } finally {

        loadingPackages.value = false
    }
}


/*
|--------------------------------------------------------------------------
| Select package
|--------------------------------------------------------------------------
*/

const selectPackage = (id) => {

    /*
     * Don't allow changing the package
     * while payment is processing.
     */

    if (processingPayment.value) {
        return
    }

    selectedPackageId.value = id

    error.value = ''
}


/*
|--------------------------------------------------------------------------
| Initialize Stripe
|--------------------------------------------------------------------------
*/

const initializeStripe = async () => {

    /*
     * Don't load Stripe multiple times.
     */

    if (stripe.value) {
        return true
    }

    try {

        stripe.value = await loadStripe(
            import.meta.env.VITE_STRIPE_KEY
        )

        if (!stripe.value) {

            error.value =
                'Could not initialize Stripe.'

            return false
        }

        return true

    } catch (err) {

        console.error(err)

        error.value =
            'Could not initialize Stripe.'

        return false
    }
}


/*
|--------------------------------------------------------------------------
| Create PaymentIntent
|--------------------------------------------------------------------------
*/

const createPaymentIntent = async () => {

    if (!selectedPackageId.value) {

        error.value =
            'Please select a package.'

        return null
    }

    creatingPayment.value = true
    error.value = ''

    try {

        const response = await axios.post(
            '/api/payment/create-intent',
            {
                packageId:
                    selectedPackageId.value
            }
        )

        return response.data.clientSecret

    } catch (err) {

        console.error(err)

        error.value =
            err.response?.data?.message ||
            'Could not create payment.'

        return null

    } finally {

        creatingPayment.value = false
    }
}


/*
|--------------------------------------------------------------------------
| Start payment
|--------------------------------------------------------------------------
*/

const startPayment = async () => {

    if (!selectedPackageId.value) {

        error.value =
            'Please select a package.'

        return
    }

    error.value = ''


    /*
     * 1. Load Stripe
     */

    const stripeInitialized =
        await initializeStripe()

    if (!stripeInitialized) {
        return
    }


    /*
     * 2. Ask Laravel to create:
     *
     * Payment
     * PaymentIntent
     */

    const clientSecret =
        await createPaymentIntent()

    if (!clientSecret) {
        return
    }


    /*
     * 3. Create Stripe Elements
     */

    elements.value =
        stripe.value.elements({
            clientSecret
        })


    /*
     * 4. Create Payment Element
     */

    paymentElement.value =
        elements.value.create('payment')


    /*
     * 5. Tell Vue to render
     *    the container.
     */

    paymentStarted.value = true


    /*
     * 6. Wait for Vue DOM update.
     *
     * Without this, #payment-element
     * does not exist yet.
     */

    await nextTick()


    /*
     * 7. Make sure the DOM element exists.
     */

    if (!paymentElementContainer.value) {

        error.value =
            'Payment element container was not found.'

        return
    }


    /*
     * 8. Mount Stripe Payment Element.
     */

    paymentElement.value.mount(
        paymentElementContainer.value
    )
}


/*
|--------------------------------------------------------------------------
| Submit payment
|--------------------------------------------------------------------------
*/

const submitPayment = async () => {

    if (!stripe.value) {
        return
    }

    if (!elements.value) {
        return
    }

    processingPayment.value = true
    error.value = ''


    try {

        /*
         * Validate Payment Element
         */

        const {
            error: submitError
        } = await elements.value.submit()


        if (submitError) {

            error.value =
                submitError.message

            processingPayment.value = false

            return
        }


        /*
         * Confirm PaymentIntent
         */

        const {
            error: paymentError
        } = await stripe.value.confirmPayment({

            elements: elements.value,

            confirmParams: {

                return_url:
                    window.location.origin +
                    '/payment/success'
            }
        })


        /*
         * Stripe may return an error
         * instead of redirecting.
         */

        if (paymentError) {

            error.value =
                paymentError.message

            processingPayment.value = false

            return
        }


        /*
         * Normally confirmPayment redirects
         * to return_url.
         *
         * Therefore we don't mark the
         * payment as completed here.
         */

    } catch (err) {

        console.error(err)

        error.value =
            'Something went wrong while processing the payment.'

        processingPayment.value = false
    }
}


/*
|--------------------------------------------------------------------------
| Cancel payment
|--------------------------------------------------------------------------
*/

const cancelPayment = () => {

    if (processingPayment.value) {
        return
    }


    /*
     * Destroy Stripe Payment Element.
     */

    if (paymentElement.value) {

        paymentElement.value.destroy()

        paymentElement.value = null
    }


    /*
     * Remove Elements instance.
     */

    elements.value = null


    /*
     * Hide payment form.
     */

    paymentStarted.value = false


    error.value = ''
}


/*
|--------------------------------------------------------------------------
| Lifecycle
|--------------------------------------------------------------------------
*/

onMounted(() => {

    fetchPackages()
})


onBeforeUnmount(() => {

    if (paymentElement.value) {

        paymentElement.value.destroy()

        paymentElement.value = null
    }
})
</script>


<template>

    <div class="payment-container">


        <!--
        |--------------------------------------------------------------------------
        | Title
        |--------------------------------------------------------------------------
        -->

        <h2>
            Select package
        </h2>


        <!--
        |--------------------------------------------------------------------------
        | Loading packages
        |--------------------------------------------------------------------------
        -->

        <div v-if="loadingPackages">

            Loading packages...

        </div>


        <!--
        |--------------------------------------------------------------------------
        | Packages
        |--------------------------------------------------------------------------
        -->

        <div
            v-else
            class="packages"
        >

            <label
                v-for="packageVal in packages"
                :key="packageVal.id"
                style="
                    display: block;
                    margin-bottom: 10px;
                "
            >

                <input
                    type="radio"
                    name="package"
                    :value="packageVal.id"
                    v-model="selectedPackageId"
                    :disabled="processingPayment"
                >

                {{ packageVal.title }}

                -
                
                €{{ packageVal.price }}

            </label>

        </div>


        <!--
        |--------------------------------------------------------------------------
        | Selected package
        |--------------------------------------------------------------------------
        -->

        <div
            v-if="selectedPackage"
            style="
                margin-top: 20px;
                margin-bottom: 20px;
            "
        >

            <strong>
                Selected package:
            </strong>

            {{ selectedPackage.title }}

            <br>

            <strong>
                Price:
            </strong>

            €{{ selectedPackagePrice }}

        </div>


        <!--
        |--------------------------------------------------------------------------
        | Error
        |--------------------------------------------------------------------------
        -->

        <div
            v-if="error"
            style="
                color: red;
                margin: 15px 0;
            "
        >

            {{ error }}

        </div>


        <!--
        |--------------------------------------------------------------------------
        | Start payment
        |--------------------------------------------------------------------------
        -->

        <div
            v-if="!paymentStarted"
            style="margin-top: 20px;"
        >

            <button
                type="button"
                @click="startPayment"
                :disabled="
                    !selectedPackageId ||
                    creatingPayment ||
                    loadingPackages
                "
            >

                {{
                    creatingPayment
                        ? 'Preparing payment...'
                        : 'Continue to payment'
                }}

            </button>

        </div>


        <!--
        |--------------------------------------------------------------------------
        | Stripe Payment
        |--------------------------------------------------------------------------
        -->

        <div
            v-if="paymentStarted"
            class="stripe-payment"
            style="
                margin-top: 30px;
                max-width: 500px;
            "
        >

            <h3>
                Payment
            </h3>


            <!--
            |--------------------------------------------------------------------------
            | Stripe Payment Element container
            |--------------------------------------------------------------------------
            -->

            <div
                ref="paymentElementContainer"
            ></div>


            <!--
            |--------------------------------------------------------------------------
            | Buttons
            |--------------------------------------------------------------------------
            -->

            <div
                style="
                    margin-top: 20px;
                    display: flex;
                    gap: 10px;
                "
            >

                <button
                    type="button"
                    @click="submitPayment"
                    :disabled="processingPayment"
                >

                    {{
                        processingPayment
                            ? 'Processing...'
                            : 'Pay €' + selectedPackagePrice
                    }}

                </button>


                <button
                    type="button"
                    @click="cancelPayment"
                    :disabled="processingPayment"
                >

                    Cancel

                </button>

            </div>

        </div>

    </div>

</template>
