// src/components/Admin/AdminDashboard.jsx
import React, { useState, useEffect } from 'react';
import { Routes, Route, Link, useLocation } from 'react-router-dom';
import axios from 'axios';
import { useSelector } from 'react-redux';
import { Chart as ChartJS, ArcElement, Tooltip, Legend, CategoryScale, LinearScale, BarElement, Title } from 'chart.js';
import { Pie, Bar } from 'react-chartjs-2';
import ProductsManagement from './ProductsManagement';
import OrdersManagement from './OrdersManagement';
import UsersManagement from './UsersManagement';

ChartJS.register(ArcElement, Tooltip, Legend, CategoryScale, LinearScale, BarElement, Title);

const AdminDashboard = () => {
  const [dashboardData, setDashboardData] = useState(null);
  const [loading, setLoading] = useState(true);
  const { token } = useSelector((state) => state.auth);
  const location = useLocation();

  useEffect(() => {
    fetchDashboardData();
  }, []);

  const fetchDashboardData = async () => {
    try {
      const response = await axios.get('http://localhost:8000/api/admin/dashboard', {
        headers: { Authorization: `Bearer ${token}` }
      });
      setDashboardData(response.data.data);
    } catch (error) {
      console.error('Error fetching dashboard data:', error);
    } finally {
      setLoading(false);
    }
  };

  if (loading) {
    return (
      <div className="flex justify-center items-center h-64">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
      </div>
    );
  }

  const pieData = dashboardData ? {
    labels: ['Pending', 'Paid', 'Shipped', 'Delivered'],
    datasets: [{
      data: [
        dashboardData.order_stats?.pending || 0,
        dashboardData.order_stats?.paid || 0,
        dashboardData.order_stats?.shipped || 0,
        dashboardData.order_stats?.delivered || 0
      ],
      backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0'],
    }],
  } : null;

  return (
    <div className="container mx-auto px-4 py-8">
      <h1 className="text-3xl font-bold mb-8">Admin Dashboard</h1>
      
      {/* Stats Cards */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div className="bg-white rounded-lg shadow-md p-6">
          <div className="text-gray-500 text-sm">Total Users</div>
          <div className="text-3xl font-bold mt-2">{dashboardData?.total_users || 0}</div>
        </div>
        <div className="bg-white rounded-lg shadow-md p-6">
          <div className="text-gray-500 text-sm">Total Orders</div>
          <div className="text-3xl font-bold mt-2">{dashboardData?.total_orders || 0}</div>
        </div>
        <div className="bg-white rounded-lg shadow-md p-6">
          <div className="text-gray-500 text-sm">Total Products</div>
          <div className="text-3xl font-bold mt-2">{dashboardData?.total_products || 0}</div>
        </div>
        <div className="bg-white rounded-lg shadow-md p-6">
          <div className="text-gray-500 text-sm">Total Revenue</div>
          <div className="text-3xl font-bold mt-2">₹{dashboardData?.total_revenue || 0}</div>
        </div>
      </div>
      
      {/* Navigation Tabs */}
      <div className="bg-white rounded-lg shadow-md">
        <div className="border-b">
          <div className="flex">
            <Link 
              to="/admin" 
              className={`px-6 py-3 hover:bg-gray-100 ${location.pathname === '/admin' ? 'border-b-2 border-blue-600 text-blue-600' : ''}`}
            >
              Overview
            </Link>
            <Link 
              to="/admin/products" 
              className={`px-6 py-3 hover:bg-gray-100 ${location.pathname === '/admin/products' ? 'border-b-2 border-blue-600 text-blue-600' : ''}`}
            >
              Products
            </Link>
            <Link 
              to="/admin/orders" 
              className={`px-6 py-3 hover:bg-gray-100 ${location.pathname === '/admin/orders' ? 'border-b-2 border-blue-600 text-blue-600' : ''}`}
            >
              Orders
            </Link>
            <Link 
              to="/admin/users" 
              className={`px-6 py-3 hover:bg-gray-100 ${location.pathname === '/admin/users' ? 'border-b-2 border-blue-600 text-blue-600' : ''}`}
            >
              Users
            </Link>
          </div>
        </div>
        
        <div className="p-6">
          <Routes>
            <Route path="/" element={
              <div>
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                  <div>
                    <h2 className="text-xl font-semibold mb-4">Order Status Distribution</h2>
                    {pieData && <Pie data={pieData} />}
                  </div>
                  <div>
                    <h2 className="text-xl font-semibold mb-4">Recent Activity</h2>
                    <div className="space-y-3">
                      <p className="text-gray-600">Welcome to ShopEase Pro Admin Panel</p>
                      <p className="text-gray-600">Use the tabs above to manage:</p>
                      <ul className="list-disc list-inside text-gray-600 space-y-1">
                        <li>Products - Add, edit, or delete products</li>
                        <li>Orders - Track and update order status</li>
                        <li>Users - Manage user roles and permissions</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            } />
            <Route path="products" element={<ProductsManagement />} />
            <Route path="orders" element={<OrdersManagement />} />
            <Route path="users" element={<UsersManagement />} />
          </Routes>
        </div>
      </div>
    </div>
  );
};

export default AdminDashboard;