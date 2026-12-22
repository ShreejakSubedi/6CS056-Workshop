@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Student Details</h1>
        <p class="mt-2 text-sm text-slate-600">View the selected student record.</p>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-slate-500">ID</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $student->id }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Name</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $student->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Email</dt>
                <dd class="mt-1 break-words font-semibold text-slate-900">{{ $student->email }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Phone</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $student->phone }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-slate-500">Address</dt>
                <dd class="mt-1 text-slate-900">{{ $student->address }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Date of Birth</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $student->date_of_birth?->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Age</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>
        </dl>

        <div class="mt-8 flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center rounded-md bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-600">
                Edit Student
            </a>
            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Back to Students
            </a>
        </div>
    </section>
@endsection
