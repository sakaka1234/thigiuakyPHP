<main class="min-h-48 w-full flex flex-col bg-gradient-to-r from-slate-100 to-slate-300 rounded-2xl px-5 py-4">
    <div class= "flex gap-2">
        <img src=<?php echo Helper::get_url('images/magnifying-glass.png');?> alt="magnifying-glass" class="h-7 w-7 mt-1">
        <h3 class="font-sans text-2xl font-bold bg-gradient-to-r from-sky-500 to-indigo-500
                    bg-clip-text text-transparent">
            Tìm kiếm
        </h3>
    </div>

    <div class="flex">
        <form class= "flex flex-col gap-3 w-full">
            <label for="timkiem" class="font-sans text-xl font-medium bg-gradient-to-r from-sky-500 to-indigo-500
                    bg-clip-text text-transparent">
                Từ khóa (Mã SV, Họ tên)
            </label>
            <input 
            type="text" 
            name="timkiem" 
            placeholder="Nhập mã SV hoặc họ tên"
            class="w-full px-4 py-2 border-2 border-gray-300 rounded-xl
            focus:outline-none focus:ring-2 focus:border-sky-500
                text-gray-700 placeholder-gray-400 
                transition duration-300 ease-in-out"
            >
    
        </form>
    </div>
</main>