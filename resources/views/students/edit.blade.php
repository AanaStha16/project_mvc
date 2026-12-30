@extends('layouts.app')
@section('title', 'Edit Student')
@section('breadcrumb', 'Edit Student')
@section('content')
    <a href="{{ route('students.index') }}" class="back-link">← &nbsp; Back to students</a>
    <section class="page-heading form-page-heading"><div><p class="eyebrow">STUDENT MANAGEMENT</p><h1>Edit student</h1><p class="page-description">Update the information for {{ $student->name }}.</p></div></section>
    <div class="form-layout"><form method="POST" action="{{ route('students.update', $student) }}">@csrf @method('PUT') @include('students._form', ['buttonText' => '✓ Save Changes'])</form><aside class="tip-panel"><div class="tip-circle">✎</div><h3>Editing a record</h3><p>Any changes you save will update the existing student rather than adding another record.</p><div class="tip-divider"></div><p class="tip-small">Student ID #{{ str_pad($student->id, 4, '0', STR_PAD_LEFT) }}</p></aside></div>
@endsection
