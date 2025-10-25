<!-- Header -->
<section class="bg-gradient-to-r from-emerald-400 to-emerald-600 text-white rounded-xl shadow-md p-6 flex flex-col md:flex-row items-center gap-6">
    
    <!-- Foto Profil -->
    <div class="flex-shrink-0">
        <img src="{{ asset('image/fawwaz.png') }}" alt="Foto Profil {{ $profileData['fullName'] }}" 
             class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white shadow-lg">
    </div>

    <!-- Info Profil -->
    <div class="flex-1 text-center md:text-left">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-2">{{ $profileData['fullName'] }}</h1>
        <p class="text-lg md:text-xl opacity-90 mb-2">{{ $profileData['headline'] }}</p>
        
</section>
