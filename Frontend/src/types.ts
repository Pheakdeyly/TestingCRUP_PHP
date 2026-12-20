export interface Student {
  id: string
  name: string
  email: string
  phone: string
  course: string
  year: string
  status: 'Active' | 'Pending' | 'Inactive'
  balance: number
  joined: string
}

export type AppPage = 'dashboard' | 'students' | 'create' | 'edit' | 'pos'
