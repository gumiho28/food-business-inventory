@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-xl font-semibold text-gray-800">Current Kitchen Stock</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-orange-100 text-orange-800 uppercase text-xs leading-normal">
                        <th class="py-3 px-6 border-b">ID</th>
                        <th class="py-3 px-6 border-b">Item Name</th>
                        <th class="py-3 px-6 border-b">Category</th>
                        <th class="py-3 px-6 border-b text-center">Stock Quantity</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm font-light">
                    @foreach($items as $item)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-6">{{ $item->id }}</td>
                            <td class="py-3 px-6 font-medium font-bold">{{ $item->name }}</td>
                            <td class="py-3 px-6 text-gray-500">
                                <span class="bg-gray-200 text-gray-700 py-1 px-3 rounded-full text-xs">
                                    {{ $item->category }}
                                </span>
                            </td>
                            <td class="py-3 px-6 text-center font-semibold">
                                {{ $item->quantity }} {{ $item->unit }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection