import React, { useState } from 'react';
import axios from 'axios';
import { useNavigate } from 'react-router-dom';
import Navbar from '../components/Navbar';

const Login = () => {
  const [form, setForm] = useState({ email: '', password: '' });
  const [msg, setMsg] = useState('');
  const [error, setError] = useState('');
  const navigate = useNavigate();

  const handleChange = (e) => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setMsg('');
    setError('');

    try {
      const res = await axios.post('http://localhost:8000/api/userlogin', form, {
        headers: { 'Content-Type': 'application/json' },
      });

      localStorage.setItem('otp_user_id', res.data.user_id);
      setMsg(res.data.message);

      navigate('/verify-otp');

    } catch (err) {
      if (err.response?.status === 422) {
        setError('Please fill in all fields correctly.');
      } else {
        setError(err.response?.data?.message || 'Login failed.');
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
          <h2 className="text-2xl font-bold text-center text-blue-600 mb-4">Login</h2>

          <input
            type="email"
            name="email"
            value={form.email}
            onChange={handleChange}
            placeholder="Email"
            required
            className="w-full border px-3 py-2 rounded"
          />

          <input
            type="password"
            name="password"
            value={form.password}
            onChange={handleChange}
            placeholder="Password"
            required
            className="w-full border px-3 py-2 rounded"
          />

          <button
            type="submit"
            className="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700"
          >
            Send OTP
          </button>

          {msg && <p className="text-green-600 text-center">{msg}</p>}
          {error && <p className="text-red-500 text-center">{error}</p>}
        </form>
      </div>
    </>
  );
};

export default Login;
