@extends('layouts.main')
@section('title', 'Manage Departments')

@section('content')

<div class="page-header">
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>›</span>
        <span class="current">Departments</span>
    </div>
    
    <a href="{{ route('departments.create') }}" class="btn-add">+ Add Department</a>    
</div>

