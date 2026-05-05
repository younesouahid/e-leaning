@extends('welcome.master')

@section('content')
<style>
  
  .page-title {
    margin-bottom: 30px;
  }

  /* Success message */
  .alert-success {
    padding: 15px;
    background-color: #77ba87; /* theme color */
    color: white;
    border-radius: 6px;
    margin-bottom: 20px;
  }

  /* Form inputs */
  .form-control {
    margin-bottom: 15px;
    padding: 10px;
    width: 100%;
    border-radius: 6px;
    border: 1px solid #ccc;
  }

  /* Button */
  button {
    background-color: #D689FF; /* theme color */
    color: white;
    padding: 12px 25px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s;
  }

  button:hover {
    background-color: #c178e6; /* slightly darker on hover */
  }
</style>

</style>
<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Contact</h1>
              <p class="mb-0">Odio et unde deleniti. Deserunt numquam exercitationem. Officiis quo odio sint voluptas consequatur ut a odio voluptatem. Sit dolorum debitis veritatis natus dolores. Quasi ratione sint. Sit quaerat ipsum dolorem.</p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="{{route('welcome.home')}}">Home</a></li>
            <li class="current">Contact</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

     

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Address</h3>
                <p>A108 Adam Street, New York, NY 535022</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Call Us</h3>
                <p>+1 5589 55488 55</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="500">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Us</h3>
                <p>info@example.com</p>
              </div>
            </div><!-- End Info Item -->

          </div>

          <div class="container" style="max-width: 600px; margin-top: 30px;">

    <!-- Success message -->
    <div id="success-message" class="alert-success" style="display: none;"></div>

    <!-- Contact Form -->
    <form id="contact-form" action="{{ route('message.send') }}" method="POST">
        @csrf

        <input type="text" name="name" class="form-control" placeholder="Your Name" value="{{ old('name') }}" required>
        <div class="error-message text-danger" id="error-name"></div>

        <input type="email" name="email" class="form-control" placeholder="Your Email" value="{{ old('email') }}" required>
        <div class="error-message text-danger" id="error-email"></div>

        <input type="text" name="subject" class="form-control" placeholder="Subject" value="{{ old('subject') }}" required>
        <div class="error-message text-danger" id="error-subject"></div>

        <textarea name="message" class="form-control" rows="6" placeholder="Message" required>{{ old('message') }}</textarea>
        <div class="error-message text-danger" id="error-message"></div>

        <button type="submit">Send Message</button>
    </form>

</div>


        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

  <script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('contact-form');
    const successDiv = document.getElementById('success-message');

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        // Clear previous messages
        successDiv.style.display = 'none';
        document.querySelectorAll('.error-message').forEach(el => el.innerText = '');

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success){
                successDiv.innerText = data.success;
                successDiv.style.display = 'block';
                form.reset();
            } else if(data.errors){
                for(const field in data.errors){
                    const errorDiv = document.getElementById(`error-${field}`);
                    if(errorDiv){
                        errorDiv.innerText = data.errors[field][0];
                    }
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });
});
</script>
@endsection