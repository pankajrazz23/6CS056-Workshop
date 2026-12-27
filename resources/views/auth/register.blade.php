@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="mx-auto w-full max-w-md py-4">
    <div class="mb-6 text-center">
        <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Training Institute</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Create your account</h1>
        <p class="mt-2 text-sm text-slate-600">Register to get started with the management system.</p>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        @include('partials.errors')

        <form action="{{ route('register') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700" for="name">Name</label>
                <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700" for="email">Email</label>
                <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700" for="password">Password</label>
                <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" type="password" id="password" name="password" autocomplete="new-password" required>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700" for="password_confirmation">Confirm Password</label>
                <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
            </div>

            <button class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200" type="submit">Create Account</button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Already have an account?
            <a class="font-semibold text-indigo-600 hover:text-indigo-700" href="{{ route('login') }}">Log in</a>
        </p>
    </section>
</div>
@endsection
