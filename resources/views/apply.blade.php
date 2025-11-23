@extends('layout.app')

@section('title', 'Apply')

@section('content')
    <div class="w-full flex flex-col items-center py-5 mt-5">
        <form action="{{ route('apply.store') }}" method="POST" enctype="multipart/form-data"
            class="w-full p-10 bg-white rounded-2xl shadow-lg border border-gray-200">
            @csrf

            <h2 class="text-2xl font-semibold mb-8 text-gray-800">Apply For Beasiswa</h2>

            @if(session('success'))
            <div class="py-2 text-center rounded-full border-2 border-teal-600 my-8">
                <h1 class="text-teal-600 font-medium">{{ session('success') }}</h1>
            </div>
            @endif

            @if ($errors->any())
                <div class="py-2 text-center rounded-full border-2 border-rose-600 my-8">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li class="text-rose-600 font-medium">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-2 gap-6">
            
                <div class="col-span-full flex flex-col">
                    <label for="name" class="text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="name" id="name" placeholder="John Doe"
                        class="px-3 py-2 rounded-lg border border-gray-300 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-teal-500 focus:outline-none transition"
                        required
                        oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')">
                </div>
            
                <div class="flex flex-col">
                    <label for="email" class="text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" placeholder="info@example.com"
                        class="px-3 py-2 rounded-lg border border-gray-300 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-teal-500 focus:outline-none transition"
                        required>
                </div>
            
                <div class="flex flex-col">
                    <label for="no_hp" class="text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="text" name="no_hp" id="no_hp" maxlength="13" placeholder="08XXXXXXXXX"
                        class="px-3 py-2 rounded-lg border border-gray-300 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-teal-500 focus:outline-none transition"
                        required
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 13);" />
                </div>
            
                <div class="flex flex-col">
                    <label for="semester" class="text-sm font-medium text-gray-700 mb-1">Semester</label>
                    <select name="semester" id="semester"
                        class="px-3 py-2.5 rounded-lg border border-gray-300 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-teal-500 focus:outline-none transition"
                        required>
                        <option value="" selected class="text-gray-500">Pilih</option>
                        @foreach (range(1, 8) as $no)
                            <option value="{{ $no }}">{{ $no }}</option>
                        @endforeach
                    </select>
                </div>
            
                <div class="flex flex-col">
                    <label for="ipk" class="text-sm font-medium text-gray-700 mb-1">IPK</label>
                    <input type="number" name="ipk" id="ipk" step="0.01" readonly
                        class="px-3 py-2 rounded-lg border border-gray-300 bg-gray-100 cursor-not-allowed">
                </div>
            
                <div class="flex flex-col">
                    <label for="beasiswa_id" class="text-sm font-medium text-gray-700 mb-1">Chosen Beasiswa</label>
                    <select name="beasiswa_id" id="beasiswa_id"
                        class="px-3 py-2.5 rounded-lg border border-gray-300 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-teal-500 focus:outline-none transition"
                        required>
                        <option value="" selected class="text-gray-500">Pilih</option>
                        @foreach ($beasiswas as $data)
                            <option value="{{ $data->id }}">{{ $data->name }}</option>
                        @endforeach
                    </select>
                </div>
            
                <div class="flex flex-col">
                    <label for="cert" class="text-sm font-medium text-gray-700 mb-1">Upload File</label>
                
                    <div class="flex items-center gap-3 p-1 border border-gray-300 rounded-lg bg-gray-50">
                        <label for="cert"
                            class="px-3 py-2 bg-teal-600 text-white rounded-md cursor-pointer text-sm font-medium hover:bg-teal-700 transition">
                            Choose File
                        </label>
                    
                        <span id="fileName" class="text-gray-500 text-sm truncate">No Chosen File</span>
                    
                        <input type="file" name="cert" id="cert" class="hidden" required accept="image/*">
                    </div>
                </div>
            </div>
        
            <div class="flex items-center gap-4 mt-10">
                <a href="/"
                    class="w-full py-3 rounded-lg bg-gray-200 text-center hover:bg-gray-300 font-medium shadow-md transition">
                    Cancel
                </a>

                <button type="submit" id="submit"
                    class="w-full py-3 rounded-lg text-white font-medium shadow-md transition">
                    Apply
                </button>
            </div>

            
            
            
        </form>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('cert');
            const fileNameSpan = document.getElementById('fileName');

            fileInput.addEventListener('change', function() {
                if (fileInput.files.length > 0) {
                    fileNameSpan.textContent = fileInput.files[0].name;
                    fileNameSpan.classList.remove('text-gray-500');
                    fileNameSpan.classList.add('text-black');
                } else {
                    fileNameSpan.textContent = 'No Chosen File';
                    fileNameSpan.classList.remove('text-black');
                    fileNameSpan.classList.add('text-gray-500');
                }
            });

            const ipk = document.getElementById('ipk');

            const randomIpk = Math.random() * 2 + 2;
            const formatIpk = randomIpk.toFixed(2);

            ipk.value = formatIpk;

            const ipkValue = parseFloat(formatIpk);

            const beasiswa = document.getElementById('beasiswa_id');
            const submit = document.getElementById('submit');

            if (ipkValue < 3.00) {
                if (beasiswa) {
                    beasiswa.disabled = true;
                    beasiswa.classList.add('bg-gray-400');
                    submit.disabled = true;
                    submit.classList.add('bg-teal-700/60','cursor-not-allowed');
                }
            } else {
                if (beasiswa) {
                    beasiswa.disabled = false;
                    submit.disabled = false;
                    submit.classList.add('bg-teal-600','hover:bg-teal-700', 'cursor-pointer');
                }
            }
        });
    </script>
@endsection