<template>
    <div class="p-6 max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Students</h1>
            <button 
                @click="openModal()" 
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition"
            >
                + Add a new student
            </button>
        </div>

        <div v-if="isLoading" class="p-8 text-center text-gray-500">
            Loading...        
        </div>

        

        <div v-else class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
          

            <div v-if="students && students.length > 0">

            Filters


            <input type="text" @change="fetchStudents" v-model="filterName" placeholder="Filter by name" class="border rounded px-2 py-1 mb-4 w-full" />

            </div>
          
          
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-xs text-gray-500 uppercase">
                        <th class="p-4">Name</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Phone</th>
                        <th class="p-4">Age</th>
                        <th class="p-4">Lessons Balance</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <tr v-for="student in students" :key="student.id" class="hover:bg-gray-50/50">
                        <td class="p-4 font-medium text-gray-900">{{ student.name }}</td>
                        <td class="p-4 text-gray-600">{{ student.email }}</td>
                        <td class="p-4 text-gray-600">{{ student.phone || '—' }}</td>
                        <td class="p-4 text-gray-600">{{ student.age ?? '—' }}</td>
                        <td class="p-4 text-gray-600">{{ student.lessons_balance ?? 0 }}</td>
                        <td class="p-4">
                            <span
                                class="px-2 py-1 rounded-full text-xs font-semibold"
                                :class="student.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'"
                            >
                                {{ student.is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="p-4 text-right space-x-2">
                            <button
                                @click="openModal(student)"
                                class="text-indigo-600 hover:text-indigo-900 font-medium text-xs"
                            >
                                Edit
                            </button>
                            <button
                                @click="deleteStudent(student.id)"
                                class="text-red-600 hover:text-red-900 font-medium text-xs"
                            >
                                Delete
                            </button>

                            <button 
                            @click="openDepositModal(student)"
                          class="text-indigo-600 hover:text-indigo-900 font-medium text-xs">Deposit Lessons
                            </button>
                        </td>
                    </tr>
                    <tr v-if="students && !students.length">
                        <td colspan="6" class="p-6 text-center text-gray-400">
                            No students found.
                        </td>
                    </tr>
                </tbody>
            </table>

        </div>


        <!-- Pagination Footer -->
      <div class="px-6 pl-0 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        
        <!-- Pagination Controls -->
        <div class="flex items-center gap-1">
          <!-- Previous Button -->
          <button 
            @click="links.currentPage--; fetchStudents()" 
            :disabled="links.currentPage === 1"
            class="px-3 py-1.5 text-xs font-medium rounded-md border border-slate-200 text-slate-600 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed transition-colors"
          >
            Previous
          </button>

          <!-- Page Numbers -->
          <button 
            v-for="page in links.last" 
            :key="page"
            @click="links.currentPage = page; fetchStudents()"
            class="w-8 h-8 text-xs font-medium rounded-md transition-colors"
            :class="links.currentPage === page 
              ? 'bg-indigo-600 text-white shadow-sm' 
              : 'text-slate-600 border border-slate-200 hover:bg-slate-50'"
          >
            {{ page }}
          </button>

          <!-- Next Button -->
          <button 
            @click="links.currentPage++; fetchStudents()"
            :disabled="links.currentPage === links.last || links.last === 0"
            class="px-3 py-1.5 text-xs font-medium rounded-md border border-slate-200 text-slate-600 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed transition-colors"
          >
            Next
          </button>
        </div>

      </div>



      <div v-if="isDepositModalOpen" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-2xl">

                     <h2 class="text-xl font-bold mb-4 text-gray-800">
                        Add Lessons to Student
                </h2>

                <form @submit.prevent="submitDepositForm" class="space-y-4">

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Amount *</label>
                        <input 
                            v-model="depositForm.lessons_balance" 
                            type="number" 
                            required
                            class="w-full border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" 
                        />
                        <span v-if="errors.lessons_balance" class="text-red-500 text-xs">{{ errors.lessons_balance[0] }}</span>
                    </div>


                    <div class="flex justify-end space-x-2 pt-4 border-t">
                        <button 
                            type="button" 
                            @click="closeDepositModal" 
                            class="px-4 py-2 border rounded-lg text-sm text-gray-600 hover:bg-gray-50"
                        >
Cancel                        </button>
                        <button 
                            type="submit" 
                            :disabled="isSubmittingDeposit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700 disabled:opacity-50"
                        >
                            {{ isSubmittingDeposit ? 'Saving...' : 'Save' }}
                        </button>
                    </div>
                    </form>
                </div>
      </div>



    <div v-if="isModalOpen" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-2xl">
                <h2 class="text-xl font-bold mb-4 text-gray-800">
                    {{ isEditing ? 'Edit Student' : 'New Student' }}
                </h2>

                <form @submit.prevent="submitForm" class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Name *</label>
                        <input 
                            v-model="form.name" 
                            type="text" 
                            required
                            class="w-full border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" 
                        />
                        <span v-if="errors.name" class="text-red-500 text-xs">{{ errors.name[0] }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Email *</label>
                            <input 
                                v-model="form.email" 
                                type="email" 
                                required
                                class="w-full border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" 
                            />
                            <span v-if="errors.email" class="text-red-500 text-xs">{{ errors.email[0] }}</span>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Phone</label>
                            <input 
                                v-model="form.phone" 
                                type="text" 
                                class="w-full border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" 
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 items-center">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Age</label>
                         <input 
    type="number" 
    v-model.number="form.age" 
    @change="clampAge"
                                    class="w-full border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" 

  />                           
                        </div>
                        <div class="flex items-center pt-5">
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input 
                                    v-model="form.is_active" 
                                    type="checkbox" 
                                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" 
                                />
                                <span class="text-sm font-medium text-gray-700">Active</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-2 pt-4 border-t">
                        <button 
                            type="button" 
                            @click="closeModal" 
                            class="px-4 py-2 border rounded-lg text-sm text-gray-600 hover:bg-gray-50"
                        >
Cancel                        </button>
                        <button 
                            type="submit" 
                            :disabled="isSubmitting"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700 disabled:opacity-50"
                        >
                            {{ isSubmitting ? 'Saving...' : 'Save' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{ isDepositModalOpen }}
</template>

<script setup>
import { ref, onMounted, reactive } from 'vue'
import axios from 'axios'

const students = ref([])
const isLoading = ref(true)
const isSubmitting = ref(false)
const isSubmittingDeposit = ref(false)

const isModalOpen = ref(false)
const isDepositModalOpen = ref(false)
const isEditing = ref(false)
const currentStudentId = ref(null)
const errors = ref({})

const filterName = ref('')

const form = reactive({
    name: '',
    email: '',
    phone: '',
    age: 18,
    is_active: true,
})

const depositForm = reactive({
    lessons_balance: 0,
})


const clampAge = () => {
  if (form.age < 18) form.age = 18
  if (form.age > 80) form.age = 80
}


const links = reactive({
    first: null,
    last: 0,
    prev: null,
    next: null,
    perPage:0,
    total:0,
    currentPage:0
})



const fetchStudents = async () => {
    try {
        isLoading.value = true
        const response = await axios.get('/api/students', {
            params: {
                name: filterName.value,
                page: links.currentPage || 1
            }
        })
        students.value = response.data.data;

        links.total = response.data.meta.total;
        links.perPage = response.data.meta.per_page;
        links.last = response.data.meta.last_page;
        links.first = response.data.links.first;
        links.currentPage = response.data.meta.current_page;
    } catch (error) {
        console.error('Error fetching students:', error)
    } finally {
        isLoading.value = false
    }
}

onMounted(() => {
    fetchStudents()
})

const resetDepositForm = () => {
    depositForm.lessons_balance = 0
    errors.value = {}
}

const openDepositModal = (student) => {
    resetDepositForm()
    currentStudentId.value = student.id
    isDepositModalOpen.value = true
}

const closeDepositModal = () => {
    isDepositModalOpen.value = false
    resetDepositForm()
}

const submitDepositForm = async () => {
    isSubmittingDeposit.value = true
    errors.value = {}

    try {
        const response = await axios.post(`/api/students/${currentStudentId.value}/deposit`, depositForm)
        const index = students.value.findIndex(s => s.id === currentStudentId.value)
        if (index !== -1) {
            students.value[index] = response.data.data;
        }
        closeDepositModal()
    } catch (error) {
        if (error.response && error.response.status === 422) {
            errors.value = error.response.data.errors
        } else {
            alert('Something went wrong. Please try again later.')
        }
    } finally {
        isSubmittingDeposit.value = false
    }
}




const resetForm = () => {
    form.name = ''
    form.email = ''
    form.phone = ''
    form.age = 18;
    form.is_active = true
    errors.value = {}
}

const openModal = (student = null) => {
    resetForm()
    if (student) {
        isEditing.value = true
        currentStudentId.value = student.id
        form.name = student.name
        form.email = student.email
        form.phone = student.phone || ''
        form.age = student.age ?? 18
        form.is_active = Boolean(student.is_active)
    } else {
        isEditing.value = false
        currentStudentId.value = null
    }
    isModalOpen.value = true
}


const closeModal = () => {
    isModalOpen.value = false
    resetForm()
}

const submitForm = async () => {
    isSubmitting.value = true
    errors.value = {}

    try {
        if (isEditing.value) {
            const response = await axios.put(`/api/students/${currentStudentId.value}`, form)
            const index = students.value.findIndex(s => s.id === currentStudentId.value)
            if (index !== -1) {
                students.value[index] = response.data.data
            }
        } else {
            const response = await axios.post('/api/students', form)
            students.value.unshift(response.data.data)
        }
        closeModal()
    } catch (error) {
        if (error.response && error.response.status === 422) {
            errors.value = error.response.data.errors
        } else {
            alert('Something went wrong. Please try again later.')
        }
    } finally {
        isSubmitting.value = false
    }
}

const deleteStudent = async (id) => {
    if (!confirm('Are you sure you want to delete this student?')) return

    try {
        await axios.delete(`/api/students/${id}`)
        students.value = students.value.filter(s => s.id !== id)
    } catch (error) {
        console.error('Error deleting student:', error)
        alert('Failed to delete student.')
    }
}

</script>