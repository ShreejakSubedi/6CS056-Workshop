@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Course Details</h1>
        <p class="mt-2 text-sm text-slate-600">View the selected course information.</p>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-slate-500">ID</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $course->id }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Name</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $course->name }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-slate-500">Description</dt>
                <dd class="mt-1 text-slate-900">{{ $course->description }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Duration</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $course->duration }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Fee</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ number_format((float) $course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Difficulty</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Active</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
        </dl>

        <div class="mt-8 flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-md bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-600">
                Edit Course
            </a>
            <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Back to Courses
            </a>
        </div>
    </section>
@endsection
