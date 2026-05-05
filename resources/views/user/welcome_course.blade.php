@extends('user.course')

@section('content2')
<style>
    .join-course-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 70vh;
        text-align: center;
    }

    .join-course-card {
        background: #fff;
        padding: 40px 50px;
        border-radius: 18px;
        max-width: 600px;
        width: 90%;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .join-course-card:hover {
        transform: translateY(-5px);
    }

    .join-course-card h1 {
        color: #333;
        font-size: 2rem;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .join-course-card p {
        color: #555;
        font-size: 1.1rem;
        margin-bottom: 25px;
    }

    
</style>

<div class="join-course-container">
    <div class="join-course-card">
        <h1>Welcome to Your Learning Journey </h1>
        <p>Join your course from the navigation menu beside and start exploring your lessons, resources, and activities.</p>
        
    </div>
</div>
@endsection
