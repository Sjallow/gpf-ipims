@extends('layouts.app')

@section('title', $title)
@section('breadcrumb', 'PIU Headquarters / '.$title)
@section('page-title', $title)
@section('page-description', $description)

@section('content')
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm text-slate-500">This unit workspace is ready for operational modules and records.</p>
    </div>
@endsection
