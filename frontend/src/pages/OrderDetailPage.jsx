import React, { useState, useEffect } from 'react';
import { useParams, Link } from 'react-router-dom';
import axios from 'axios';
import { useSelector } from 'react-redux';
import { TruckIcon, CheckCircleIcon, ClockIcon, ArrowLeftIcon } from '@heroicons/react/24/outline';

const OrderDetailPage = () => {
  const { id } = useParams();
  const [order, setOrder] = useState(null);
  const [loading, setLoading] = useState(true);
  const { token } = useSelector((state) => state.auth);

  useEffect(() => {
    fetchOrderDetails();
  }, [id]);

  const fetchOrderDetails = async () => {
    try {
      const response = await axios.get(`http://localhost:8000/api/orders/${id}`, {
        headers: { Authorization: `Bearer ${token}` }
      });
      setOrder(response.data.data);
    } catch (error) {
      console.error('Error fetching order details:', error);
    } finally {
      setLoading(false);
    }
  };

  const getStatusColor = (status) => {
    switch(status) {
      case 'pending': return 'bg-yellow-100 text-yellow-800';
      case 'paid': return 'bg-blue-100 text-blue-800';
      case 'shipped': return 'bg-purple-100 text-purple-800';
      case 'delivered': return 'bg-green-100 text-green-800';
      case 'cancelled': return 'bg-red-100 text-red-800';
      default: return 'bg-gray-100 text-gray-800';
    }
  };

  if (loading) {
    return (
      <div className="flex justify-center items-center h-64">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
      </div>
    );
  }

  if (!order) {
    return (
      <div className="text-center py-12">
        <p className="text-gray-500">Order not found</p>
      </div>
    );
  }

  return (
    <div className="container mx-auto px-4 py-8">
      <Link to="/orders" className="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
        <ArrowLeftIcon className="h-4 w-4 mr-1" />
        Back to Orders
      </Link>
      
      <div className="bg-white rounded-lg shadow-md overflow-hidden">
        <div className="bg-gray-50 px-6 py-4 border-b">
          <div className="flex justify-between items-center">
            <div>
              <h1 className="text-2xl font-bold">Order #{order.order_number}</h1>
              <p className="text-gray-600 mt-1">
                Placed on {new Date(order.created_at).toLocaleDateString()}
              </p>
            </div>
            <span className={`px-3 py-1 rounded-full text-sm font-semibold ${getStatusColor(order.status)}`}>
              {order.status.toUpperCase()}
            </span>
          </div>
        </div>
        
        <div className="p-6">
          {/* Order Timeline */}
          <div className="mb-8">
            <h2 className="text-lg font-semibold mb-4">Order Status</h2>
            <div className="flex items-center justify-between">
              <div className="flex-1">
                <div className="flex items-center">
                  <div className={`w-8 h-8 rounded-full flex items-center justify-center ${
                    ['pending', 'paid', 'shipped', 'delivered'].includes(order.status) 
                      ? 'bg-green-500 text-white' 
                      : 'bg-gray-300'
                  }`}>
                    <ClockIcon className="h-4 w-4" />
                  </div>
                  <div className={`flex-1 h-1 mx-2 ${
                    ['paid', 'shipped', 'delivered'].includes(order.status) 
                      ? 'bg-green-500' 
                      : 'bg-gray-300'
                  }`}></div>
                </div>
                <p className="text-sm text-center mt-2">Order Placed</p>
              </div>
              
              <div className="flex-1">
                <div className="flex items-center">
                  <div className={`w-8 h-8 rounded-full flex items-center justify-center ${
                    ['paid', 'shipped', 'delivered'].includes(order.status) 
                      ? 'bg-green-500 text-white' 
                      : 'bg-gray-300'
                  }`}>
                    <CheckCircleIcon className="h-4 w-4" />
                  </div>
                  <div className={`flex-1 h-1 mx-2 ${
                    ['shipped', 'delivered'].includes(order.status) 
                      ? 'bg-green-500' 
                      : 'bg-gray-300'
                  }`}></div>
                </div>
                <p className="text-sm text-center mt-2">Payment Confirmed</p>
              </div>
              
              <div className="flex-1">
                <div className="flex items-center">
                  <div className={`w-8 h-8 rounded-full flex items-center justify-center ${
                    ['shipped', 'delivered'].includes(order.status) 
                      ? 'bg-green-500 text-white' 
                      : 'bg-gray-300'
                  }`}>
                    <TruckIcon className="h-4 w-4" />
                  </div>
                  <div className={`flex-1 h-1 mx-2 ${
                    ['delivered'].includes(order.status) 
                      ? 'bg-green-500' 
                      : 'bg-gray-300'
                  }`}></div>
                </div>
                <p className="text-sm text-center mt-2">Shipped</p>
              </div>
              
              <div className="flex-1">
                <div className="flex items-center">
                  <div className={`w-8 h-8 rounded-full flex items-center justify-center ${
                    order.status === 'delivered' 
                      ? 'bg-green-500 text-white' 
                      : 'bg-gray-300'
                  }`}>
                    <CheckCircleIcon className="h-4 w-4" />
                  </div>
                </div>
                <p className="text-sm text-center mt-2">Delivered</p>
              </div>
            </div>
          </div>
          
          {/* Order Items */}
          <div className="mb-8">
            <h2 className="text-lg font-semibold mb-4">Order Items</h2>
            <div className="space-y-4">
              {order.items.map((item) => (
                <div key={item.id} className="flex items-center space-x-4 p-4 border rounded-lg">
                  <img
                    src={item.product.image ? `http://localhost:8000/storage/${item.product.image}` : 'https://via.placeholder.com/80'}
                    alt={item.product.name}
                    className="w-20 h-20 object-cover rounded"
                  />
                  <div className="flex-1">
                    <Link to={`/products/${item.product.id}`} className="font-semibold hover:text-blue-600">
                      {item.product.name}
                    </Link>
                    <p className="text-sm text-gray-600">Quantity: {item.quantity}</p>
                  </div>
                  <div className="text-right">
                    <p className="font-semibold">₹{item.price}</p>
                    <p className="text-sm text-gray-600">Total: ₹{item.quantity * item.price}</p>
                  </div>
                </div>
              ))}
            </div>
          </div>
          
          {/* Order Summary */}
          <div className="border-t pt-6">
            <div className="flex justify-end">
              <div className="w-full md:w-1/2">
                <div className="space-y-2">
                  <div className="flex justify-between">
                    <span className="text-gray-600">Subtotal</span>
                    <span>₹{order.subtotal}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-gray-600">Shipping</span>
                    <span>₹{order.shipping_cost}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-gray-600">Tax (18% GST)</span>
                    <span>₹{order.tax}</span>
                  </div>
                  <div className="border-t pt-2 mt-2">
                    <div className="flex justify-between text-lg font-bold">
                      <span>Total</span>
                      <span className="text-blue-600">₹{order.total}</span>
                    </div>
                  </div>
                </div>
                
                <div className="mt-6 pt-6 border-t">
                  <h3 className="font-semibold mb-2">Shipping Information</h3>
                  <p className="text-sm text-gray-600">{order.shipping_address}</p>
                  <p className="text-sm text-gray-600 mt-1">Phone: {order.phone}</p>
                  {order.notes && (
                    <p className="text-sm text-gray-600 mt-1">Notes: {order.notes}</p>
                  )}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default OrderDetailPage;