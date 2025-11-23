@extends('layout.app')

@section('title', 'Results')

@section('content')
  <div class="w-full flex flex-col items-center py-10">
    <h1 class="text-2xl font-bold mb-8 uppercase tracking-wide text-gray-700">
      List Of Applicants
    </h1>
    <div class="w-full bg-white rounded-xl shadow-lg border border-gray-200 p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 uppercase text-xs font-semibold">
                        <th class="px-4 py-3 text-center w-12">#</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Phone</th>
                        <th class="px-4 py-3 text-left">Semester</th>
                        <th class="px-4 py-3 text-left">IPK</th>
                        <th class="px-4 py-3 text-left">Beasiswa</th>
                        <th class="px-4 py-3 text-left">Berkas</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right w-24">Action</th>
                    </tr>
                </thead>
              
                <tbody class="divide-y divide-gray-200">
                    @foreach ($applies as $data)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-center font-medium text-gray-700">
                                {{ $loop->iteration }}
                            </td>
                          
                            <td class="px-4 py-3 text-gray-800">{{ $data->name }}</td>
                            <td class="px-4 py-3 text-gray-800">{{ $data->email }}</td>
                            <td class="px-4 py-3 text-gray-800">{{ $data->no_hp }}</td>
                            <td class="px-4 py-3 text-gray-800">{{ $data->semester }}</td>
                            <td class="px-4 py-3 text-gray-800">{{ $data->ipk }}</td>
                          
                            <td class="px-4 py-3 text-gray-800">{{ $data->beasiswa->name }}</td>
                          
                            <td class="px-4 py-3">
                                <a href="{{ asset('storage/' . $data->cert) }}"
                                  target="_blank"
                                  class="text-teal-600 font-medium underline">
                                  View Photo
                                </a>
                            </td>
                          
                            <td class="px-4 py-3">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                    {{ $data->status 
                                        ? 'bg-green-100 text-green-700' 
                                        : 'bg-red-100 text-red-700' }}">
                                    {{ $data->status ? 'Verifikasi' : 'Belum Terverifikasi' }}
                                </span>
                            </td>
                          
                            <td class="px-3 py-3 text-right">
                                <form action="{{ route('apply.destroy', $data->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')   
                                    <button
                                        class="px-5 py-1.5 text-xs font-medium text-white bg-red-600 
                                        hover:bg-red-700 rounded-lg shadow-sm transition hover:cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
          
            @if($applies->total() > $n)
                <div class="pt-4 border-t mt-4">
                    {{ $applies->links() }}
                </div>
            @endif
        </div>
    </div>
  </div>
@endsection