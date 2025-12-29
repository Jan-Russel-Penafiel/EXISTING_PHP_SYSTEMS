export interface User {
  id: string;
  name: string;
  email: string;
  phone: string;
  role: 'admin' | 'client';
}

export interface Appointment {
  id: string;
  clientId: string;
  date: string;
  time: string;
  status: 'pending' | 'confirmed' | 'cancelled';
  service: string;
  paymentStatus: 'pending' | 'completed';
}

export interface Service {
  id: string;
  name: string;
  duration: number;
  price: number;
  description: string;
}