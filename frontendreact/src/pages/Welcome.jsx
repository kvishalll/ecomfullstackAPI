import React from 'react';
import { Link } from 'react-router-dom';

const Welcome = () => {
  return (
    <div className="bg-gradient-to-br from-white via-blue-50 to-purple-100 text-gray-800 min-h-screen">
      <header className="bg-white shadow sticky top-0 z-50 px-6 py-4 flex justify-between">
        <h1 className="text-2xl font-bold text-blue-600">MyApp</h1>
        <nav className="space-x-6">
          <Link to="/" className="hover:text-blue-600">Home</Link>
          <Link to="/login" className="hover:text-blue-600">Login</Link>
          <Link to="/register" className="hover:text-blue-600">Register</Link>
        </nav>
      </header>

      <main className="py-20 px-6 text-center">
        <h2 className="text-5xl font-extrabold mb-6">Welcome to <span className="text-blue-600">MyApp</span></h2>
        <p className="text-lg mb-6">Explore smarter shopping with MyApp.</p>
        <div className="space-x-4">
          <Link to="/login" className="px-6 py-3 bg-blue-600 text-white rounded-lg">🚀 Login</Link>
          <Link to="/register" className="px-6 py-3 bg-white border border-gray-300 text-blue-600 rounded-lg">✍️ Register</Link>
        </div>
      </main>
    </div>
  );
};

export default Welcome;
