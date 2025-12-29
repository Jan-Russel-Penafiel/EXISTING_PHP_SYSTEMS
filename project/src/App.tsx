import React from 'react';
import { Layout } from './components/Layout';
import { Calendar, Clock, User, CreditCard } from 'lucide-react';

function App() {
  return (
    <Layout>
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        {/* Quick Actions */}
        <div className="col-span-full">
          <h2 className="text-2xl font-bold text-gray-900 mb-4">Quick Actions</h2>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <QuickActionCard
              icon={<Calendar className="h-6 w-6" />}
              title="Book Appointment"
              description="Schedule a new appointment"
            />
            <QuickActionCard
              icon={<Clock className="h-6 w-6" />}
              title="View Schedule"
              description="Check your upcoming appointments"
            />
            <QuickActionCard
              icon={<User className="h-6 w-6" />}
              title="Profile"
              description="Manage your account"
            />
            <QuickActionCard
              icon={<CreditCard className="h-6 w-6" />}
              title="Payments"
              description="View payment history"
            />
          </div>
        </div>

        {/* Upcoming Appointments */}
        <div className="col-span-full lg:col-span-2">
          <h2 className="text-2xl font-bold text-gray-900 mb-4">Upcoming Appointments</h2>
          <div className="bg-white rounded-lg shadow">
            <div className="p-6">
              <p className="text-gray-500">No upcoming appointments</p>
            </div>
          </div>
        </div>

        {/* Quick Stats */}
        <div className="col-span-full lg:col-span-1">
          <h2 className="text-2xl font-bold text-gray-900 mb-4">Statistics</h2>
          <div className="bg-white rounded-lg shadow p-6">
            <div className="space-y-4">
              <StatCard title="Total Appointments" value="0" />
              <StatCard title="Completed" value="0" />
              <StatCard title="Pending" value="0" />
            </div>
          </div>
        </div>
      </div>
    </Layout>
  );
}

interface QuickActionCardProps {
  icon: React.ReactNode;
  title: string;
  description: string;
}

function QuickActionCard({ icon, title, description }: QuickActionCardProps) {
  return (
    <div className="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow cursor-pointer">
      <div className="text-indigo-500 mb-4">{icon}</div>
      <h3 className="text-lg font-semibold text-gray-900 mb-1">{title}</h3>
      <p className="text-sm text-gray-500">{description}</p>
    </div>
  );
}

interface StatCardProps {
  title: string;
  value: string;
}

function StatCard({ title, value }: StatCardProps) {
  return (
    <div className="flex justify-between items-center">
      <span className="text-gray-600">{title}</span>
      <span className="text-xl font-semibold text-gray-900">{value}</span>
    </div>
  );
}

export default App;