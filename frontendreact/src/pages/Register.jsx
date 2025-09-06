import React, { useState } from 'react';
import axios from 'axios';
import { useNavigate } from 'react-router-dom';
import Navbar from '../components/Navbar';

const Register = () => {
  const [form, setForm] = useState({
    first_name: '',
    last_name: '',
    email: '',
    password: '',
    password_confirmation: ''
  });
  const [msg, setMsg] = useState('');
  const [errors, setErrors] = useState({});
  const navigate = useNavigate();

  const handleChange = (e) => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setErrors({});
    setMsg('');

    try {
      const res = await axios.post('http://localhost:8000/api/register', form);

      localStorage.setItem('token', res.data.token);
      setMsg(res.data.message);
      
      setTimeout(() => {
        navigate('/userlogin');
      }, 1000);
    } catch (err) {
      if (err.response?.status === 422) {
        setErrors(err.response.data.errors);
      } else {
        setMsg(' Registration failed. Please try again.');
      }
    }
  };

  return (
    <>
      <Navbar />
      <div className="min-h-screen flex items-center justify-center bg-gray-50">
        <form
          onSubmit={handleSubmit}
          className="p-8 bg-white shadow-md rounded max-w-md w-full space-y-4"
        >
          <h2 className="text-2xl font-bold text-blue-600 text-center">Register</h2>

          <input
            name="first_name"
            type="text"
            placeholder="First Name"
            value={form.first_name}
            onChange={handleChange}
            className="border p-2 w-full rounded"
            required
          />
          {errors.first_name && <p className="text-red-500 text-sm">{errors.first_name[0]}</p>}

          <input
            name="last_name"
            type="text"
            placeholder="Last Name"
            value={form.last_name}
            onChange={handleChange}
            className="border p-2 w-full rounded"
            required
          />
          {errors.last_name && <p className="text-red-500 text-sm">{errors.last_name[0]}</p>}

          <input
            name="email"
            type="email"
            placeholder="Email"
            value={form.email}
            onChange={handleChange}
            className="border p-2 w-full rounded"
            required
          />
          {errors.email && <p className="text-red-500 text-sm">{errors.email[0]}</p>}

          <input
            name="password"
            type="password"
            placeholder="Password"
            value={form.password}
            onChange={handleChange}
            className="border p-2 w-full rounded"
            required
          />
          {errors.password && <p className="text-red-500 text-sm">{errors.password[0]}</p>}

          <input
            name="password_confirmation"
            type="password"
            placeholder="Confirm Password"
            value={form.password_confirmation}
            onChange={handleChange}
            className="border p-2 w-full rounded"
            required
          />

          <button
            type="submit"
            className="w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700"
          >
            Register
          </button>

          {msg && <p className="text-center text-sm text-gray-700 mt-2">{msg}</p>}
        </form>
      </div>
    </>
  );
};

export default Register;
