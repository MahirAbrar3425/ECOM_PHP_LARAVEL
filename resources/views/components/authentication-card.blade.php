<div class="center-div min-h-screen  pt-6 sm:pt-0 bg-gray-100">
    
    <div class="logo-container">
        {{ $logo }}
    </div>

    <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
        {{ $slot }}
    </div>
    
    
</div>

<style>
    .logo-container {
        max-width: 100px; /* Adjust this value to your desired logo size */
        margin-bottom: 20px; /* Add some space below the logo if needed */
    }
    .center-div {
  display: flex;
  justify-content: center;
  align-items: center;
}

</style>