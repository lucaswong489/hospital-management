@extends('layouts.app')
@section('title', 'HR Dashboard')
@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Welcome, {{ auth()->user()->name }} 👔</h2>
        <p class="text-gray-500 text-sm mt-1">{{ now()->format('l, d F Y') }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-indigo-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Total Employees</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $data['total_employees'] }}</p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-tie text-indigo-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Active Employees</p>
                    <p class="text-3xl font-bold text-green-600">{{ $data['active_employees'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Access -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
            <i class="fas fa-tools text-teal-600"></i> Quick Access
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('employees.index') }}"
               class="bg-indigo-50 text-indigo-700 p-4 rounded-xl text-center hover:bg-indigo-100 transition-all">
                <i class="fas fa-users text-2xl mb-2 block"></i>
                <span class="text-sm font-medium">Employees</span>
            </a>
            <a href="{{ route('attendances.index') }}"
               class="bg-blue-50 text-blue-700 p-4 rounded-xl text-center hover:bg-blue-100 transition-all">
                <i class="fas fa-clock text-2xl mb-2 block"></i>
                <span class="text-sm font-medium">Attendance</span>
            </a>
            <a href="{{ route('shifts.index') }}"
               class="bg-green-50 text-green-700 p-4 rounded-xl text-center hover:bg-green-100 transition-all">
                <i class="fas fa-calendar-week text-2xl mb-2 block"></i>
                <span class="text-sm font-medium">Shifts</span>
            </a>
            <a href="{{ route('payrolls.index') }}"
               class="bg-yellow-50 text-yellow-700 p-4 rounded-xl text-center hover:bg-yellow-100 transition-all">
                <i class="fas fa-money-bill-wave text-2xl mb-2 block"></i>
                <span class="text-sm font-medium">Payroll</span>
            </a>
        </div>
    </div>
</div>
@endsection