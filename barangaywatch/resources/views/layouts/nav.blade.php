<nav class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-indigo-700 via-blue-600 to-cyan-500 shadow-lg backdrop-blur-md border-b border-white/10 transition-all duration-300">
  <div class="w-full px-6 sm:px-10 py-3 flex items-center justify-between">

    <!-- LEFT: Brand + Shortcuts -->
    <div class="flex items-center gap-5">
      <!-- Brand -->
      <div class="flex items-center gap-3 group">
        <div class="p-2 rounded-full bg-white/20 border border-white/30 shadow-md group-hover:scale-110 group-hover:shadow-cyan-300/40 transition-all duration-300">
          <i class="fa-solid fa-eye text-white text-xl"></i>
        </div>
        <h1 class="text-xl sm:text-2xl font-extrabold tracking-wide text-white drop-shadow-md group-hover:text-cyan-100 transition-all duration-300">
          Barangay Watch Systems
        </h1>
      </div>

      <!-- Shortcuts -->
      @auth
      <div class="flex items-center gap-3">
        <a href="{{ url('/') }}"
           class="group relative flex items-center justify-center w-10 h-10 rounded-full bg-white/10 border border-white/20 text-white hover:bg-white/20 transition-all duration-300 hover:scale-110">
          <i class="fas fa-home text-lg"></i>
          <span class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-[11px] text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            Home
          </span>
        </a>

        <a href="{{ route('dashboard') }}"
           class="group relative flex items-center justify-center w-10 h-10 rounded-full bg-white/10 border border-white/20 text-white hover:bg-white/20 transition-all duration-300 hover:scale-110">
          <i class="fas fa-chart-line text-lg"></i>
          <span class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-[11px] text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            Dashboard
          </span>
        </a>
      </div>
      @endauth
    </div>

    <!-- RIGHT: Auth Actions -->
    <div class="flex items-center gap-3">
      @auth
        <form method="POST" action="{{ route('logout') }}" class="inline">
          @csrf
          <button type="submit"
                  class="relative overflow-hidden flex items-center gap-2 px-5 py-2 rounded-full bg-white/15 text-white font-semibold shadow-lg hover:scale-105 hover:text-yellow-100 transition-all duration-300 before:absolute before:inset-0 before:bg-gradient-to-r before:from-cyan-400/20 before:to-indigo-400/20 before:opacity-0 hover:before:opacity-100 before:transition-opacity">
            <i class="fas fa-sign-out-alt"></i>
            Logout
          </button>
        </form>
      @else
        <a href="{{ route('login') }}"
           class="px-5 py-2 rounded-full bg-white/20 text-white font-semibold shadow-md hover:bg-white/30 hover:scale-105 hover:shadow-cyan-300/40 transition-all duration-300">
          Login
        </a>
        <a href="{{ route('register') }}"
           class="px-5 py-2 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 text-white font-semibold shadow-md hover:shadow-pink-400/40 hover:scale-105 transition-all duration-300">
          Register
        </a>
      @endauth
    </div>

  </div>
</nav>
