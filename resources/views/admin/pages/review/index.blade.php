@extends('admin.master')

@section('content')

<div class="mb-5">
    <h1>Reviews</h1>
    <hr>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Reviewer</th>
                <th>Description</th>
                <th>Rating</th>
                <th>Approved</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reviews as $review)
            <tr>
                <td>{{ $review->id }}</td>
                <td>{{ $review->reviewer }}</td>
                <td>{{ $review->description }}</td>
                <td>{{ $review->rating }}</td>
                <td>{{ $review->is_approved ? 'Yes' : 'No' }}</td>
                <td>
                    <!-- Actions like Approve/Reject can be added here -->
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection