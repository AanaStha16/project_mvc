@extends('layouts.app')

@section('title', 'All Students')
@section('breadcrumb', 'All Students')

@section('content')
    <section class="page-heading">
        <div><p class="eyebrow">STUDENT MANAGEMENT</p><h1>Students overview</h1><p class="page-description">A simple place to manage your student directory.</p></div>
        <a class="button button-primary" href="{{ route('students.create') }}"><span class="button-symbol">＋</span> Add Student</a>
    </section>

    <div class="stats-grid">
        <div class="stat-card"><div class="stat-top"><span>Total Students</span><span class="stat-icon lavender">♙</span></div><div class="stat-value">{{ $studentCount }}</div><p>Records in your directory</p></div>
        <div class="stat-card"><div class="stat-top"><span>Departments</span><span class="stat-icon blue">▤</span></div><div class="stat-value">{{ $departmentCount }}</div><p>Unique departments</p></div>
        <div class="stat-card"><div class="stat-top"><span>Latest Addition</span><span class="stat-icon mint">↗</span></div><div class="stat-value latest-value">{{ $latestStudent ? $latestStudent->name : 'None yet' }}</div><p>{{ $latestStudent ? 'Most recently registered' : 'Add your first student' }}</p></div>
    </div>

    <section class="panel table-panel" aria-labelledby="directory-title">
        <div class="panel-header">
            <div><h2 id="directory-title">Student directory <span class="count-pill">{{ $students->total() }}</span></h2><p>View and manage all your student records.</p></div>
            <form method="GET" action="{{ route('students.index') }}" class="search-form" role="search">
                <span class="search-symbol">⌕</span>
                <input type="search" name="search" placeholder="Search name, email, department..." aria-label="Search students" value="{{ $search }}">
                <button type="submit">Search</button>
            </form>
        </div>
        @if($students->count())
        <div class="table-scroll">
            <table class="students-table">
                <thead><tr><th>STUDENT</th><th>EMAIL ADDRESS</th><th>DEPARTMENT</th><th>DATE ADDED</th><th class="actions-th">ACTIONS</th></tr></thead>
                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td><div class="student-cell"><span class="initials">{{ strtoupper(substr($student->name, 0, 1)) }}</span><div><a class="student-name" href="{{ route('students.show', $student) }}">{{ $student->name }}</a><span class="student-id">ID #{{ str_pad($student->id, 4, '0', STR_PAD_LEFT) }}</span></div></div></td>
                        <td class="cell-email">{{ $student->email }}</td>
                        <td><span class="dept-tag">{{ $student->department }}</span></td>
                        <td class="muted-cell">{{ $student->created_at->format('M d, Y') }}</td>
                        <td><div class="table-actions">
                            <a class="action-link view-link" href="{{ route('students.show', $student) }}">View</a>
                            <a class="action-link edit-link" href="{{ route('students.edit', $student) }}">Edit</a>
                            <form method="POST" action="{{ route('students.destroy', $student) }}" class="delete-form" data-student-name="{{ $student->name }}">
                                @csrf @method('DELETE')
                                <button class="action-link delete-link" type="submit">Delete</button>
                            </form>
                        </div></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="table-footer"><span>Showing {{ $students->firstItem() }}–{{ $students->lastItem() }} of {{ $students->total() }} student(s)</span><div class="pagination-links">{{ $students->links('students.pagination') }}</div></div>
        @else
        <div class="empty-state"><div class="empty-symbol">⌕</div><h3>{{ $search !== '' ? 'No matching students' : 'No students added yet' }}</h3><p>{{ $search !== '' ? 'Try a different search term.' : 'Create your first student record to get started.' }}</p><a href="{{ $search !== '' ? route('students.index') : route('students.create') }}" class="button button-secondary">{{ $search !== '' ? 'Clear Search' : 'Add a Student' }}</a></div>
        @endif
    </section>
@endsection
