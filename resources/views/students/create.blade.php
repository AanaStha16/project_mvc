@extends('layouts.app')
@section('title', 'Add Student')
@section('breadcrumb', 'Add Student')
@section('content')
    <a href="{{ route('students.index') }}" class="back-link">← &nbsp; Back to students</a>
    <section class="page-heading form-page-heading"><div><p class="eyebrow">STUDENT MANAGEMENT</p><h1>Add a new student</h1><p class="page-description">Fill out the form below to create a student record.</p></div></section>
    <div class="form-layout"><form method="POST" action="{{ route('students.store') }}">@csrf @include('students._form', ['buttonText' => '＋ Create Student'])</form><aside class="tip-panel"><div class="tip-circle">✦</div><h3>Before you begin</h3><p>Keep student information accurate and up to date. You can always edit or remove an entry later.</p><div class="tip-divider"></div><p class="tip-small">Records are saved securely through the Laravel controller and database model.</p></aside></div>
@endsection
