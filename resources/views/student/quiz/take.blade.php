@extends('student.layouts.app')

@section('title', 'Taking Quiz')

@section('content')
<div class="container">

    <!-- Timer Bar -->
    <div class="card shadow mb-3 border-warning">
        <div class="card-body py-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $quiz->quiz_name }}</strong>
                    <span class="text-muted ms-2">{{ $questions->count() }} Questions</span>
                </div>
                <div>
                    <span class="badge bg-warning text-dark" id="timer" style="font-size: 1.2rem;">
                        <span id="minutes">{{ $quiz->duration }}</span>: <span id="seconds">00</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz Form -->
    <form id="quizForm">
        @csrf

        @foreach($questions as $index => $question)
            <div class="card shadow mb-3">
                <div class="card-body">
                    <h6 class="mb-3">
                        <span class="badge bg-primary">Q{{ $index + 1 }}</span>
                        {{ $question->question }}
                    </h6>

                    <div class="options">
                        @foreach($question->shuffled_options as $optionIndex => $option)
                            <div class="form-check mb-2">
                                <input class="form-check-input" 
                                       type="radio" 
                                       name="answers[{{ $question->id }}]" 
                                       id="q{{ $question->id }}_option{{ $optionIndex }}" 
                                       value="{{ $option }}"
                                       required>
                                <label class="form-check-label" for="q{{ $question->id }}_option{{ $optionIndex }}">
                                    {{ chr(65 + $optionIndex) }}. {{ $option }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Submit Button -->
        <div class="card shadow">
            <div class="card-body text-center">
                <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                    Submit Quiz
                </button>
                <p class="text-muted mt-2 mb-0">
                    <small>Make sure you've answered all questions before submitting</small>
                </p>
            </div>
        </div>

    </form>

</div>

<!-- Hidden data -->
<input type="hidden" id="endTime" value="{{ $endTime->timestamp }}">
<input type="hidden" id="quizId" value="{{ $quiz->id }}">

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const endTime = parseInt($('#endTime').val()) * 1000;
    const quizId = $('#quizId').val();
    let timerInterval;

    // Timer function
    function updateTimer() {
        const now = new Date().getTime();
        const timeLeft = endTime - now;

        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            $('#timer').removeClass('bg-warning').addClass('bg-danger');
            $('#minutes').text('00');
            $('#seconds').text('00');
            //ds
              alert('Time is up! Quiz will be submitted automatically.');
            submitQuiz();
            return;
        }

        const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

        $('#minutes').text(String(minutes).padStart(2, '0'));
         $('#seconds').text(String(seconds).padStart(2, '0'));

        // Change color when less than 2 minutes
        {{-- if (minutes < 2) {
            $('#timer').removeClass('bg-warning').addClass('bg-danger text-white');
        } --}}
    }

    // Start timer
    updateTimer();
    timerInterval = setInterval(updateTimer, 1000);

    // Handle form submission
    $('#quizForm').on('submit', function(e) {
        e.preventDefault();

        if (!confirm('Are you sure you want to submit?  You cannot change your answers after submission.')) {
            return;
        }

        submitQuiz();
    });

    function submitQuiz() {
        const formData = $('#quizForm').serialize();
        const $submitBtn = $('#submitBtn');

        $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Submitting...');
        clearInterval(timerInterval);

        $.ajax({
            url: '/student/quiz/' + quizId + '/submit',
            method: 'POST',
            data: formData,
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function(response) {
                if (response.success) {
                    alert('Quiz submitted successfully!');
                    window. location.href = response.redirect;
                }
            },
            error: function(xhr) {
                alert('Error submitting quiz:  ' + (xhr.responseJSON?.error || 'Please try again'));
                $submitBtn.prop('disabled', false).html('Submit Quiz');
            }
        });
    }

    // Prevent page refresh during quiz
    window.addEventListener('beforeunload', function (e) {
        e.preventDefault();
        e.returnValue = 'You have an ongoing quiz. Are you sure you want to leave?';
    });
});
</script>
@endpush