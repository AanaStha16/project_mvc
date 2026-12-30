@extends('layouts.app')
@section('title', 'Student Details')
@section('breadcrumb', 'Student Details')
@section('content')
    <a href="{{ route('students.index') }}" class="back-link">← &nbsp; Back to students</a>
    <section class="page-heading form-page-heading"><div><p class="eyebrow">STUDENT MANAGEMENT</p><h1>Student details</h1><p class="page-description">A complete view of this student record.</p></div><a class="button button-primary" href="{{ route('students.edit', $student) }}">✎ Edit Student</a></section>
    <div class="detail-panel panel"><div class="detail-banner"><span class="detail-avatar">{{ strtoupper(substr($student->name, 0, 1)) }}</span><div><h2>{{ $student->name }}</h2><span>Student ID #{{ str_pad($student->id, 4, '0', STR_PAD_LEFT) }}</span></div><span class="record-badge">Active record</span></div>
        <div class="detail-content"><h3>Personal information</h3><div class="detail-grid"><div class="detail-item"><span>FULL NAME</span><strong>{{ $student->name }}</strong></div><div class="detail-item"><span>EMAIL ADDRESS</span><strong>{{ $student->email }}</strong></div><div class="detail-item"><span>DEPARTMENT</span><strong>{{ $student->department }}</strong></div><div class="detail-item"><span>DATE ADDED</span><strong>{{ $student->created_at->format('F d, Y') }}</strong></div><div class="detail-item"><span>LAST UPDATED</span><strong>{{ $student->updated_at->format('F d, Y') }}</strong></div><div class="detail-item"><span>DATABASE ID</span><strong>#{{ $student->id }}</strong></div></div></div>
        <div class="detail-footer"><a href="{{ route('students.index') }}" class="button button-secondary">Back to Directory</a><form method="POST" action="{{ route('students.destroy', $student) }}" class="delete-form" data-student-name="{{ $student->name }}">@csrf @method('DELETE')<button type="submit" class="button button-danger">Delete Student</button></form></div>
    </div>
@endsection
