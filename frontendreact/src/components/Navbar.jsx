import React from 'react';
import { Link, useNavigate } from 'react-router-dom';

const Navbar = () => {
  const navigate = useNavigate();
  const token = localStorage.getItem('token');

  const handleLogout = () => {
    localStorage.removeItem('token');
    navigate('/login');
  };

  return (
    <header className="bg-white shadow-md sticky top-0 z-50">
      <div className="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <Link to="/" className="text-2xl font-bold text-blue-600">MyApp</Link>

        <div className="flex items-center space-x-6">
          <Link to="/" className="text-gray-700 hover:text-blue-600 transition">Home</Link>

          {!token ? (
            <>
              <Link to="/login" className="text-gray-700 hover:text-blue-600 transition">Login</Link>
              <Link to="/register" className="text-gray-700 hover:text-blue-600 transition">Register</Link>
            </>
          ) : (
            <button
              onClick={handleLogout}
              className="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300 text-sm text-gray-800"
            >
              Logout
            </button>
          )}
        </div>
      </div>
    </header>
  );
};

export default Navbar;
