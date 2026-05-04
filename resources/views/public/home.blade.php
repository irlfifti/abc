@extends('layouts.app')

@section('title', 'Информационно-презентационный сайт')

@section('content')
    <div class="min-h-screen bg-white">
        <x-public.header />
        <main>
            <x-public.hero />
            <x-public.about />
            <x-public.promotion />
            <x-public.services />
            <x-public.advantages />
            <x-public.reviews />
            <x-public.contacts />
        </main>
        <x-public.footer />
    </div>
@endsection

