import React, { useState } from 'react';
import axios from 'axios';
import { useNavigate } from 'react-router-dom';
import Navbar from '../components/Navbar';

const VerifyOtp = () => {
  const [otp, setOtp] = useState('');
  const [message, setMessage] = useState('');
  const [error, setError] = useState('');
  const navigate = useNavigate();

  const userId = localStorage.getItem('otp_user_id');

  const handleSubmit = async (e) => {
    e.preventDefault();
    setMessage('');
    setError('');

    if (!userId) {
      setError('No user ID found. Please login again.');
      return;
    }

    try {
      const res = await axios.post('http://localhost:8000/api/verify-otp', {
        user_id: userId,
        otp: otp,
      });

      localStorage.removeItem('otp_user_id');
      localStorage.setItem('token', res.data.token);
      setMessage(' OTP verified. Redirecting...');
      
      setTimeout(() => {
        navigate('/products');
      }, 1000);

    } catch (err) {
      if (err.response?.status === 403) {
        setError(' Invalid OTP.');
      } else {
        setError(' Something went wrong.');
      }
    }
  };

  return (
    <>
      <Navbar />
      <div className="min-h-screen flex items-center justify-center bg-gray-100">
        <form
          onSubmit={handleSubmit}
          className="bg-white shadow-md rounded p-8 w-full max-w-md space-y-4"
        >
          <h2 className="text-2xl font-bold text-center text-blue-600 mb-4">Verify OTP</h2>

          <input
            type="text"
            name="otp"
            value={otp}
            onChange={(e) => setOtp(e.target.value)}
            placeholder="Enter 6-digit OTP"
            maxLength={6}
            className="w-full border px-3 py-2 rounded"
            required
          />

          <button
            type="submit"
            className="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700"
          >
            Verify OTP
          </button>

          {message && <p className="text-green-600 text-center">{message}</p>}
          {error && <p className="text-red-500 text-center">{error}</p>}
        </form>
      </div>
    </>
  );
};

export default VerifyOtp;
