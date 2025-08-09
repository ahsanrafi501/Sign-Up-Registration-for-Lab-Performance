<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register & Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
  />
</head>
<body class="bg-gray-100">

  <!-- Navbar -->
  <nav class="bg-white shadow-lg fixed w-full z-50">
    <div class="container mx-auto px-4 flex justify-between items-center h-16">
      <!-- Logo -->
      <a href="#" class="text-2xl font-bold text-indigo-600 hover:text-indigo-700 transition duration-300">MyBrand</a>

      <!-- Desktop Menu -->
      <div class="hidden md:flex items-center space-x-8">
        <a href="#" class="relative text-gray-700 hover:text-indigo-600 transition duration-300 group">
          Home
          <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-600 group-hover:w-full transition-all duration-300"></span>
        </a>
        <a href="#" class="relative text-gray-700 hover:text-indigo-600 transition duration-300 group">
          About
          <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-600 group-hover:w-full transition-all duration-300"></span>
        </a>
        <a href="#" class="relative text-gray-700 hover:text-indigo-600 transition duration-300 group">
          Services
          <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-600 group-hover:w-full transition-all duration-300"></span>
        </a>
        <a href="#" class="relative text-gray-700 hover:text-indigo-600 transition duration-300 group">
          Contact
          <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-600 group-hover:w-full transition-all duration-300"></span>
        </a>
        <a href="#signUp"
           class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 hover:shadow-lg transition duration-300">
           Get Started
        </a>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="container mx-auto pt-24 px-4 flex flex-col md:flex-row justify-center gap-12">

    <!-- Sign Up -->
    <div
      class="container bg-white rounded-lg shadow-lg p-8 w-full md:w-1/2"
      id="signUp"
    >
      <h1 class="form-title text-2xl font-bold mb-6 text-indigo-600">Register</h1>
      <form method="post" action="register.php" class="space-y-6">
        <div class="input-group flex items-center gap-2 border border-gray-300 rounded px-3 py-2 focus-within:ring-2 focus-within:ring-indigo-500">
          <i class="fas fa-user text-gray-500"></i>
          <input
            type="text"
            name="fName"
            id="fName"
            placeholder="First Name"
            required
            class="w-full outline-none"
          />
          <label for="fName" class="sr-only">First Name</label>
        </div>

        <div class="input-group flex items-center gap-2 border border-gray-300 rounded px-3 py-2 focus-within:ring-2 focus-within:ring-indigo-500">
          <i class="fas fa-user text-gray-500"></i>
          <input
            type="text"
            name="lName"
            id="lName"
            placeholder="Last Name"
            required
            class="w-full outline-none"
          />
          <label for="lName" class="sr-only">Last Name</label>
        </div>

        <div class="input-group flex items-center gap-2 border border-gray-300 rounded px-3 py-2 focus-within:ring-2 focus-within:ring-indigo-500">
          <i class="fas fa-envelope text-gray-500"></i>
          <input
            type="email"
            name="email"
            id="email"
            placeholder="Email"
            required
            class="w-full outline-none"
          />
          <label for="email" class="sr-only">Email</label>
        </div>

        <div class="input-group flex items-center gap-2 border border-gray-300 rounded px-3 py-2 focus-within:ring-2 focus-within:ring-indigo-500">
          <i class="fas fa-lock text-gray-500"></i>
          <input
            type="password"
            name="password"
            id="password"
            placeholder="password"
            required
            class="w-full outline-none"
          />
          <label for="password" class="sr-only">Password</label>
        </div>

        <input
          type="submit"
          class="btn w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition duration-300 cursor-pointer"
          value="Sign Up"
          name="signUp"
        />

        <p class="or text-center text-gray-400">-------------------or---------------------------</p>
      </form>

      <div class="icons flex justify-center space-x-6 mt-4 text-2xl text-gray-500">
        <i class="fab fa-google hover:text-red-500 cursor-pointer transition duration-300"></i>
        <i class="fab fa-facebook hover:text-blue-600 cursor-pointer transition duration-300"></i>
        <i class="fab fa-linkedin hover:text-blue-500 cursor-pointer transition duration-300"></i>
      </div>

      <div class="links text-center mt-6">
        <p>Already Have an Account?</p>
        <button
          id="signInButton"
          class="text-indigo-600 hover:underline font-semibold cursor-pointer"
        >
          Sign In
        </button>
      </div>
    </div>

    <!-- Sign In -->
    <div
      class="container bg-white rounded-lg shadow-lg p-8 w-full md:w-1/2"
      id="signIn"
    >
      <h1 class="form-title text-2xl font-bold mb-6 text-indigo-600">Sign In</h1>
      <form method="post" action="register.php" class="space-y-6">
        <div class="input-group flex items-center gap-2 border border-gray-300 rounded px-3 py-2 focus-within:ring-2 focus-within:ring-indigo-500">
          <i class="fas fa-envelope text-gray-500"></i>
          <input
            type="email"
            name="email"
            id="email"
            placeholder="Email"
            required
            class="w-full outline-none"
          />
          <label for="email" class="sr-only">Email</label>
        </div>

        <div class="input-group flex items-center gap-2 border border-gray-300 rounded px-3 py-2 focus-within:ring-2 focus-within:ring-indigo-500">
          <i class="fas fa-lock text-gray-500"></i>
          <input
            type="password"
            name="password"
            id="password"
            placeholder="password"
            required
            class="w-full outline-none"
          />
          <label for="password" class="sr-only">Password</label>
        </div>

        <p class="recover text-right">
          <a href="#" class="text-indigo-600 hover:underline">Recover Password</a>
        </p>

        <input
          type="submit"
          class="btn w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition duration-300 cursor-pointer"
          value="Sign In"
          name="signIp"
        />

        <p class="or text-center text-gray-400">-------------------or---------------------------</p>
      </form>

      <div class="icons flex justify-center space-x-6 mt-4 text-2xl text-gray-500">
        <i class="fab fa-google hover:text-red-500 cursor-pointer transition duration-300"></i>
        <i class="fab fa-facebook hover:text-blue-600 cursor-pointer transition duration-300"></i>
        <i class="fab fa-linkedin hover:text-blue-500 cursor-pointer transition duration-300"></i>
      </div>

      <div class="links text-center mt-6">
        <p>Don't Have Account Yet?</p>
        <button
          id="signUpButton"
          class="text-indigo-600 hover:underline font-semibold cursor-pointer"
        >
          Sign Up
        </button>
      </div>
    </div>
         
  </div>

  <!-- Add your JS separately -->
  <script src="script.js"></script>
</body>
</html>
