<script setup lang="ts">
import { computed, ref, onMounted } from 'vue';
import api from './api/axios.js'
import Dashboard from './components/pages/DashBoard.vue'
import StudentCreate from './components/pages/StudentCreate.vue'
import StudentEdit from './components/pages/StudentEdit.vue'
import StudentList from './components/pages/Studentlist.vue'
import POS from './components/pages/POS.vue'
import type { AppPage, Student } from './types'

const students = ref<Student[]>([])

async function getStudents() {
  try {
    const response = await api.get('students.php')
    const data = Array.isArray(response.data) ? response.data : []
    students.value = data.map((student: any) => ({
      id: String(student.id),
      name: student.name,
      email: student.email || '',
      phone: student.phone || '',
      course: student.course || '',
      year: student.year || '',
      status: student.status || 'Active',
      balance: Number(student.balance || 0),
      joined: student.joined || ''
    }))

    console.log('Students loaded:', students.value)

  } catch (error) {
    console.error('Failed to fetch students:', error)
  }
}

onMounted(() => {
  getStudents()
})

const page = ref<AppPage>('dashboard')
const selectedStudent = ref<Student | null>(null)
const pageTitle = computed(() => ({
  dashboard: 'Overview',
  students: 'Students',
  create: 'Add student',
  edit: 'Edit student',
  pos: 'Fee collection',
})[page.value])

function openEdit(student: Student) {
  selectedStudent.value = student
  page.value = 'edit'
}

function collectPayment(student: Student) {
  selectedStudent.value = student
  page.value = 'pos'
}

async function saveStudent(student: Omit<Student, 'id' | 'joined'> & Partial<Pick<Student, 'id' | 'joined'>>) {
  try {
    if (student.id) {
      await api.post('update.php', student)
    } else {
      await api.post('create.php', student)
    }
    await getStudents()
    page.value = 'students'
  } catch (error) {
    console.error('Failed to save student:', error)
  }
}

async function completePayment(studentId: string, amount: number) {
  const student = students.value.find((item) => item.id === studentId)
  if (!student) return
  const balance = Math.max(0, student.balance - amount)
  try {
    await api.post('update.php', { id: studentId, balance })
    await getStudents()
    page.value = 'students'
  } catch (error) {
    console.error('Failed to record payment:', error)
  }
}
</script>

<template>
  <div class="min-h-screen bg-[#f5f7f3] lg:flex">
    <aside class="flex shrink-0 flex-col bg-[#183a2c] px-4 py-5 text-white lg:fixed lg:inset-y-0 lg:w-62 lg:px-5">
      <button class="mb-7 flex items-center gap-3 px-2 text-left" aria-label="Go to overview" @click="page = 'dashboard'">
        <span class="grid h-11 w-11 place-items-center rounded-2xl bg-[#d8e6c8] text-[#183a2c]">
          <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 20V9l8-5 8 5v11h-6v-6h-4v6H4Z" stroke-linejoin="round"/><path d="M8 10h.01M16 10h.01"/></svg>
        </span>
        <span><strong class="block text-[15px] font-semibold tracking-wide">Campusly</strong><small class="mt-0.5 block text-[11px] text-[#a9c0ae]">STUDENT PORTAL</small></span>
      </button>
      <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[.18em] text-[#8fa99a]">Workspace</p>
      <nav class="flex gap-1 overflow-x-auto lg:flex-col" aria-label="Main navigation">
        <button v-for="item in [{ id: 'dashboard', label: 'Overview', icon: '◫' }, { id: 'students', label: 'Students', icon: '♧' }, { id: 'pos', label: 'Fee collection', icon: '$' }]" :key="item.id" class="flex min-w-fit items-center gap-3 rounded-xl px-3 py-3 text-[13px] font-medium transition-colors" :class="page === item.id || (page === 'create' || page === 'edit') && item.id === 'students' ? 'bg-[#dce8cf] text-[#183a2c]' : 'text-[#c0d0c4] hover:bg-white/10 hover:text-white'" @click="page = item.id as AppPage">
          <span class="grid h-5 w-5 place-items-center text-base">{{ item.icon }}</span>{{ item.label }}
        </button>
      </nav>
      <div class="mt-7 hidden rounded-2xl border border-white/10 bg-white/6 p-4 lg:block">
        <p class="text-xs font-semibold">Need a hand?</p>
        <p class="mt-1 text-[11px] leading-5 text-[#b3c5b7]">Your campus support team is here to help.</p>
        <button class="mt-3 text-xs font-semibold text-[#dce8cf] hover:underline">Contact support ↗</button>
      </div>
      <div class="mt-auto hidden items-center gap-3 border-t border-white/10 pt-5 lg:flex">
        <span class="grid h-10 w-10 place-items-center rounded-full bg-[#c9947b] text-xs font-bold">JD</span>
        <span class="min-w-0 flex-1"><strong class="block truncate text-xs">Jordan Davis</strong><small class="mt-1 block text-[10px] text-[#a9c0ae]">Administrator</small></span>
        <button class="text-lg text-[#a9c0ae]" aria-label="Account options">···</button>
      </div>
    </aside>

    <main class="min-w-0 flex-1 lg:ml-62">
      <header class="sticky top-0 z-10 flex min-h-19 items-center justify-between border-b border-[#e7ebe4] bg-[#f8faf7]/95 px-5 backdrop-blur md:px-8">
        <div>
          <p class="text-[11px] font-medium text-[#89958c]">Campusly <span class="px-1 text-[#c2cbc3]">/</span> {{ pageTitle }}</p>
          <h1 class="mt-1 text-lg font-semibold tracking-tight text-[#20372b]">{{ pageTitle }}</h1>
        </div>
        <div class="flex items-center gap-2 md:gap-4">
          <span class="hidden text-xs text-[#77847a] sm:inline">{{ new Intl.DateTimeFormat('en', { weekday: 'short', month: 'short', day: 'numeric' }).format(new Date()) }}</span>
          <button class="relative grid h-10 w-10 place-items-center rounded-xl border border-[#e4e9e1] bg-white text-[#526258]" aria-label="Notifications">
            <svg viewBox="0 0 24 24" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span class="absolute right-2 top-2 h-1.5 w-1.5 rounded-full bg-[#d48d63]"></span>
          </button>
          <button class="grid h-9 w-9 place-items-center rounded-full bg-[#dce8cf] text-[11px] font-bold text-[#385a44] lg:hidden" aria-label="User profile">JD</button>
        </div>
      </header>

      <div class="mx-auto max-w-360 p-5 md:p-8">
        <Dashboard v-if="page === 'dashboard'" :students="students" @navigate="page = $event" @create="page = 'create'" @edit="openEdit" />
        <StudentList v-else-if="page === 'students'" :students="students" @create="page = 'create'" @edit="openEdit" @pay="collectPayment" />
        <StudentCreate v-else-if="page === 'create'" @save="saveStudent" @cancel="page = 'students'" />
        <StudentEdit v-else-if="page === 'edit' && selectedStudent" :student="selectedStudent" @save="saveStudent" @cancel="page = 'students'" />
        <POS v-else :students="students" :selected-student-id="selectedStudent?.id" @complete="completePayment" @cancel="page = 'students'" />
      </div>
    </main>
  </div>
</template>
