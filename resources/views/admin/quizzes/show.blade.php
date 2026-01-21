@extends('admin.layouts.app')

@section('title', 'Quiz Details')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3>{{ $quiz->quiz_name }}</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item">  <a   href="{{ route('admin.quizzes.index') }}">Quizzes</a></li>
                    <li class="breadcrumb-item active">{{ $quiz->quiz_name }}</li>
                </ol>
            </nav>
        </div>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
            + Add Question
        </button>
    </div>

    <!-- Quiz Info Card -->
    <div class="card shadow mb-3">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Quiz Information</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                       <strong>Class:</strong> <span class="badge bg-info">{{ $quiz->class->name }}</span>
                </div>
                <div class="col-md-3">
                    <strong>Date:</strong> {{ $quiz->quiz_date->format('M d, Y') }}
                </div>
                <div class="col-md-3">
                    <strong>Duration:</strong> <span class="badge bg-secondary">{{ $quiz->duration }} minutes</span>
                </div>
                <div class="col-md-3">
                    <strong>Status:</strong> 
                    @if($quiz->status === 'active')
                           <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Questions Card -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Questions (<span id="question-count">{{ $quiz->questions->count() }}</span>)</h5>
            <span class="badge bg-light text-dark">Total: <span id="total-questions">{{ $quiz->questions->count() }}</span></span>
        </div>
        <div class="card-body">
            <div id="questions-container">
                @if($quiz->questions->isEmpty())
                    <div id="no-questions-msg" class="text-center text-muted py-5">
                        <div class="mb-3">
                            <svg width="64" height="64" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M5. 933. 87a2.89 2.89 0 0 1 4.134 0l. 622.638. 89-.011a2.89 2.89 0 0 1 2.924 2.924l-. 01.89.636.622a2.89 2.89 0 0 1 0 4.134l-.637.622.011.89a2.89 2.89 0 0 1-2.924 2.924l-.89-.01-.622.636a2.89 2.89 0 0 1-4.134 0l-.622-.637-.89.011a2.89 2.89 0 0 1-2.924-2.924l.01-.89-. 636-.622a2.89 2.89 0 0 1 0-4.134l.637-.622-.011-.89a2.89 2.89 0 0 1 2.924-2.924l. 89.01.622-.636zM7. 002 11a1 1 0 1 0 2 0 1 1 0 0 0-2 0zm1.602-2.027c.04-. 534.198-.815.846-1.26.674-.475 1.05-1.09 1.05-1.986 0-1.325-.92-2.227-2.262-2.227-1.02 0-1.792.492-2.1 1.29A1.71 1.71 0 0 0 6 5.48c0 .393.203.64.545.64.272 0 .455-.147.564-.51. 158-.592.525-.915 1.074-.915.61 0 1.03.446 1.03 1.084 0 .563-.208.885-.822 1.325-.619.433-. 926.914-. 926 1.64v.111c0 .428.208.745.585.745.336 0 .504-.24.554-.627z"/>
                            </svg>
                        </div>
                        <h5>No questions added yet</h5>
                        <p>Click the "Add Question" button to create your first question</p>
                    </div>
                @else
                    @foreach($quiz->questions as $question)
                        <div class="card mb-3 question-card" data-id="{{ $question->id }}">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-3 question-text">
                                            <span class="badge bg-primary me-2">Q{{ $loop->iteration }}</span>
                                            <span class="question-content">{{ $question->question }}</span>
                                        </h6>
                                        <div class="ms-4">
                                            <div class="mb-2">
                                                <span class="badge bg-secondary">A</span>
                                                <span class="question-option1 ms-2">{{ $question->option_1 }}</span>
                                            </div>
                                            <div class="mb-2">
                                                <span class="badge bg-secondary">B</span>
                                                <span class="question-option2 ms-2">{{ $question->option_2 }}</span>
                                            </div>
                                            <div class="mb-2">
                                                <span class="badge bg-secondary">C</span>
                                                <span class="question-option3 ms-2">{{ $question->option_3 }}</span>
                                            </div>
                                            <div class="mt-3">
                                                <span class="badge bg-success">✓ Correct Answer</span>
                                                <span class="question-correct ms-2"><strong>{{ $question->correct_answer }}</strong></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ms-3">
                                        <button class="btn btn-sm btn-warning edit-question mb-2" 
                                                data-id="{{ $question->id }}"
                                                data-question="{{ $question->question }}"
                                                data-option1="{{ $question->option_1 }}"
                                                data-option2="{{ $question->option_2 }}"
                                                data-option3="{{ $question->option_3 }}"
                                                data-correct="{{ $question->correct_answer }}">
                                            Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger delete-question" 
                                                data-id="{{ $question->id }}">
                                            Delete
                                        </button>
                                    </div>
                                </div>
                                </div>
                        </div>
                           @endforeach
                @endif
            </div>
        </div>
    </div>

</div>

<!-- Add Question Modal -->
<div class="modal fade" id="addQuestionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Add Question</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="addQuestionForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Question <span class="text-danger">*</span></label>
                        <textarea name="question" class="form-control" rows="3" placeholder="Enter your question here" required></textarea>
                    </div>

                    <div class="alert alert-info mb-3">
                        <strong>📝 Note:</strong> Students will see 4 randomized options (3 options below + correct answer)
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Option 1 <span class="text-danger">*</span></label>
                        <input type="text" name="option_1" class="form-control" placeholder="First incorrect option" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Option 2 <span class="text-danger">*</span></label>
                        <input type="text" name="option_2" class="form-control" placeholder="Second incorrect option" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Option 3 <span class="text-danger">*</span></label>
                        <input type="text" name="option_3" class="form-control" placeholder="Third incorrect option" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Correct Answer <span class="text-danger">*</span></label>
                        <input type="text" name="correct_answer" class="form-control" placeholder="Enter the correct answer" required>
                        <small class="text-muted">This is the correct answer that will be shown with the 3 options above</small>
                    </div>

                    <div id="add-question-error" class="alert alert-danger d-none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="add-question-btn">Add Question</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Question Modal -->
<div class="modal fade" id="editQuestionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Edit Question</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editQuestionForm">
                <input type="hidden" id="edit-question-id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Question <span class="text-danger">*</span></label>
                        <textarea id="edit-question-text" name="question" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Option 1 <span class="text-danger">*</span></label>
                        <input type="text" id="edit-option1" name="option_1" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Option 2 <span class="text-danger">*</span></label>
                        <input type="text" id="edit-option2" name="option_2" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Option 3 <span class="text-danger">*</span></label>
                        <input type="text" id="edit-option3" name="option_3" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Correct Answer <span class="text-danger">*</span></label>
                        <input type="text" id="edit-correct" name="correct_answer" class="form-control" required>
                    </div>

                    <div id="edit-question-error" class="alert alert-danger d-none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="edit-question-btn">Update Question</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const quizId = {{ $quiz->id }};
    

    // ADD quesTION
    
    
    $('#addQuestionForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        const $submitBtn = $('#add-question-btn');
        const $errorDiv = $('#add-question-error');
        
        $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Adding...');
        $errorDiv.addClass('d-none');
        
        console.log('Adding question to quiz:', quizId);
        
        $.ajax({
            url: '/admin/quizzes/' + quizId + '/questions',
            method: 'POST',
            data: formData,
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function(response) {
                console.log('Question added:', response);
                
                if(response.success) {
                    
                    const addModal = bootstrap.Modal.getInstance(document.getElementById('addQuestionModal'));
                    addModal.hide();
                    
                   
                    $('#addQuestionForm')[0].reset();
                    
                    // Show success message
                    showAlert('success', 'Question added successfully!');
                    
                    
                    setTimeout(() => location.reload(), 1000);
                }
            },
            error: function(xhr) {
                   console.error('Add question error:sdsd', xhr);
                handleError(xhr, '#add-question-error');
            },
                complete: function() {
                    $submitBtn.prop('disabled', false).html('Add Question');
                }
        });
    });
    
   
    
    $(document).on('click', '.edit-question', function(e) {
        e.preventDefault();
        
        const id = $(this).data('id');
           const question = $(this).data('question');
        const option1 = $(this).data('option1');
        const option2 = $(this).data('option2');
          const option3 = $(this).data('option3');
        const correct = $(this).data('correct');
        
        console.log('Edit question clicked:', {id, question, option1, option2, option3, correct});
        
        
        $('#edit-question-id').val(id);
        $('#edit-question-text').val(question);
        $('#edit-option1').val(option1);
        $('#edit-option2').val(option2);
          $('#edit-option3').val(option3);
        $('#edit-correct').val(correct);
        $('#edit-question-error').addClass('d-none');
        
       
           const editModal = new bootstrap.Modal(document.getElementById('editQuestionModal'));
        editModal.show();
    });
    

    
    $('#editQuestionForm').on('submit', function(e) {
        e.preventDefault();
        
        const id = $('#edit-question-id').val();
           const formData = $(this).serialize();
         const $submitBtn = $('#edit-question-btn');
        const $errorDiv = $('#edit-question-error');
        
        //console.log('Submitting edit for question id:);
        
        $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Updating...');
        $errorDiv. addClass('d-none');
        
        $.ajax({
            url: '/admin/questions/' + id,
            method:  'POST',
            data: formData + '&_method=PUT',
            headers:  {'X-CSRF-TOKEN':  $('meta[name="csrf-token"]').attr('content')},
            success: function(response) {
                console.log('Update response:', response);
                
                if(response.success) {
                    // Close modal
                    const editModal = bootstrap.Modal.getInstance(document.getElementById('editQuestionModal'));
                    editModal. hide();
                    
                    
                    const $card = $('.question-card[data-id="' + id + '"]');
                    $card.find('.question-content').text(response.question. question);
                    $card. find('.question-option1').text(response.question.option_1);
                    $card.find('.question-option2').text(response.question.option_2);
                    $card.find('.question-option3').text(response.question. option_3);
                    $card.find('.question-correct').html(`<strong>${response.question.correct_answer}</strong>`);
                    
                    
                    const $editBtn = $card.find('.edit-question');
                    $editBtn.attr('data-question', response.question.question);
                    $editBtn.attr('data-option1', response.question.option_1);
                      $editBtn.attr('data-option2', response.question.option_2);
                    $editBtn.attr('data-option3', response.question.option_3);
                    $editBtn. attr('data-correct', response. question.correct_answer);
                    
                    showAlert('success', 'Question updated successfully!');
                }
            },
            error: function(xhr) {
                console. error('Update error:', xhr);
                handleError(xhr, '#edit-question-error');
            },
            complete: function() {
                $submitBtn.prop('disabled', false).html('Update Question');
            }
        });
    });
    

    
    $(document).on('click', '.delete-question', function(e) {
        e.preventDefault();
        
        const id = $(this).data('id');
        const $card = $('.question-card[data-id="' + id + '"]');
        
        console.log('Delete question clicked:', id);
        
        if(! confirm('Are you sure you want to delete this question?')) {
            return;
        }
        
        // Disable button
        $(this).prop('disabled', true).text('Deleting...');
        
        $.ajax({
            url: '/admin/questions/' + id,
            method: 'POST',
            data: {
                _method: 'DELETE',
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log('Delete response:', response);
                
                if(response.success) {
                    $card.fadeOut(300, function() {
                        $(this).remove();
                        
                        // Check if no questions left
                        if($('.question-card').length === 0) {
                            $('#questions-container').html(`
                                <div id="no-questions-msg" class="text-center text-muted py-5">
                                    <div class="mb-3">
                                          <svg width="64" height="64" fill="currentColor" viewBox="0 0 16 16">
                                               <path d="M5. 933. 87a2.89 2.89 0 0 1 4.134 0l. 622.638. 89-.011a2.89 2.89 0 0 1 2.924 2.924l-.01.89.636.622a2.89 2.89 0 0 1 0 4.134l-.637.622.011.89a2.89 2.89 0 0 1-2.924 2.924l-.89-.01-.622.636a2.89 2.89 0 0 1-4.134 0l-.622-.637-.89.011a2.89 2.89 0 0 1-2.924-2.924l.01-. 89-.636-.622a2.89 2.89 0 0 1 0-4.134l.637-.622-.011-.89a2.89 2.89 0 0 1 2.924-2.924l. 89.01.622-.636zM7. 002 11a1 1 0 1 0 2 0 1 1 0 0 0-2 0zm1.602-2.027c. 04-. 534.198-.815.846-1.26. 674-.475 1.05-1.09 1.05-1.986 0-1.325-.92-2.227-2.262-2.227-1.02 0-1.792.492-2.1 1.29A1.71 1.71 0 0 0 6 5.48c0 .393.203.64.545.64.272 0 .455-.147.564-.51. 158-.592.525-.915 1.074-.915.61 0 1.03.446 1.03 1.084 0 .563-.208.885-.822 1.325-.619.433-. 926.914-. 926 1.64v.111c0 .428.208.745.585.745.336 0 .504-.24.554-.627z"/>
                                        </svg>
                                    </div>
                                    <h5>No questions added yet</h5>
                                        <p>Click the "Add Question" button to create your first question</p>
                                </div>
                            `);
                        } else {
                             
                            $('.question-card').each(function(index) {
                                $(this).find('.question-text . badge').text('Q' + (index + 1));
                            });
                        }
                        
                        
                        const newCount = $('.question-card').length;
                        $('#question-count').text(newCount);
                        $('#total-questions').text(newCount);
                    });
                    
                    showAlert('success', 'Question deleted successfully!');
                }
            },
            error: function(xhr) {
                console.error('Delete error:', xhr);
                showAlert('danger', xhr.responseJSON?. message || 'Failed to delete question');
                
                
                $card.find('.delete-question').prop('disabled', false).text('Delete');
            }
        });
    });
    
 
    
    function showAlert(type, message) {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        $('. container > .alert').remove();
        $('.container').prepend(alertHtml);
        
          setTimeout(() => {
              $('.alert').fadeOut(300, function() {
                $(this).remove();
     });
        }, 3000);
    }
    
    function handleError(xhr, errorDiv) {
        const errors = xhr.responseJSON?.errors || {};
          let msg = '<ul class="mb-0">';
        
        if (Object.keys(errors).length > 0) {
              Object.values(errors).forEach(error => {
                msg += `<li>  ${error[0]}</li>`;
            });
        } else {
            msg += `<li>${xhr.responseJSON?.message || 'An error occurred'}</li>`;
        }
        
        msg += '</ul>';
        $(errorDiv).html(msg).removeClass('d-none');
    }
    
  
    
  //  console.log('Quiz show page loaded for quiz ID:', quizId);
    //console.log('Questions found:', $('.question-card').length);
});
</script>
@endpush