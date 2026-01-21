@extends('admin.layouts.app')

@section('title', 'Quizzes')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Quizzes</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createQuizModal">
            + Create Quiz
        </button>
    </div>

    <div class="card shadow">
        <div class="card-body">
               <table class="   table table-bordered table-striped" id="quizzes-table">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Quiz Name</th>
                          <th>Class</th>
                        <th>Date</th>
                          <th>Duration</th>
                        <th>Questions</th>
                        <th>Status</th>
                        <th width="250">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quizzes as $quiz)
                        <tr data-id="{{ $quiz->id }}">
                            <td>{{ $loop->iteration }}</td>
                            <td class="quiz-name">{{ $quiz->quiz_name }}</td>
                            <td class="quiz-class" data-class-id="{{ $quiz->class_id }}">
                                <span class="badge bg-info">{{ $quiz->class->name }}</span>
                            </td>
                              <td class="quiz-date" data-date="{{ $quiz->quiz_date->format('Y-m-d') }}">
                                {{ $quiz->quiz_date->format('M d, Y') }}
                            </td>
                            <td class="quiz-duration">
                                <span class=" badge bg-secondary">{{ $quiz->duration }} min</span>
                            </td>
                            <td class="quiz-questions">
                                <span class="badge bg-primary">{{ $quiz->questions()->count() }}</span>
                            </td>
                            <td class="quiz-status">
                                @if($quiz->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                   @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.quizzes.show', $quiz) }}" class="btn btn-sm btn-info">
                                    View
                                </a>
                                <button class="btn btn-sm btn-warning edit-quiz"  data-id="{{ $quiz->id }}" data-name="{{ $quiz->quiz_name }}" data-date="{{ $quiz->quiz_date->format('Y-m-d') }}"   data-duration="{{ $quiz->duration }}"  data-class-id="{{ $quiz->class_id }}"  data-status="{{ $quiz->status }}">
                                    Edit
                                </button>
                                <button class="btn btn-sm btn-danger delete-quiz"  data-id="{{ $quiz->id }}" data-name="{{ $quiz->quiz_name }}">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr id="no-data-row">
                            <td colspan="8" class="text-center">No quizzes found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            
            <div class="mt-3">
                {{ $quizzes->links() }}
            </div>
        </div>
    </div>

</div>

<!-- Creat -->
<div class="modal fade" id="createQuizModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Create New Quiz</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="createQuizForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Quiz Name <span class="text-danger">*</span></label>
                        <input type="text" name="quiz_name" class="form-control" placeholder="e.g., Mathematics Quiz - Chapter 1" required>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Quiz Date <span class="text-danger">*</span></label>
                            <input type="date" name="quiz_date" class="form-control" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Duration (minutes) <span class="text-danger">*</span></label>
                            <input type="number" name="duration" class="form-control" value="30" min="1" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Class <span class="text-danger">*</span></label>
                        <select name="class_id" class="form-control" required>
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="create-quiz-error" class="alert alert-danger d-none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="create-quiz-btn">Save Quiz</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit -->
<div class="modal fade" id="editQuizModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Edit Quiz</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editQuizForm">
                <input type="hidden" id="edit-quiz-id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Quiz Name <span class="text-danger">*</span></label>
                        <input type="text" id="edit-quiz-name" name="quiz_name" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Quiz Date <span class="text-danger">*</span></label>
                            <input type="date" id="edit-quiz-date" name="quiz_date" class="form-control" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Duration (minutes) <span class="text-danger">*</span></label>
                            <input type="number" id="edit-quiz-duration" name="duration" class="form-control" min="1" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select id="edit-quiz-status" name="status" class="form-control">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Class <span class="text-danger">*</span></label>
                        <select id="edit-quiz-class" name="class_id" class="form-control" required>
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="edit-quiz-error" class="alert alert-danger d-none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="edit-quiz-btn">Update Quiz</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    
    // new qz
    $('#createQuizForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        const $submitBtn = $('#create-quiz-btn');
        const $errorDiv = $('#create-quiz-error');
        
        $submitBtn. prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');
        $errorDiv.addClass('d-none');
        
        $.ajax({
            url: '{{ route("admin.quizzes.store") }}',
            method: 'POST',
            data: formData,
            headers:  {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function(response) {
                if(response.success) {
                    $('#createQuizModal').modal('hide');
                    $('#createQuizForm')[0].reset();
                    showAlert('success', 'Quiz created successfully!');
                    setTimeout(() => location.reload(), 1000);
                }
            },
            error: function(xhr) {
                handleError(xhr, '#create-quiz-error');
            },
            complete: function() {
                $submitBtn.prop('disabled', false).html('Save Quiz');
            }
        });
    });
    
    // edit QZ - Modal
    $('.edit-quiz').on('click', function() {
        $('#edit-quiz-id').val($(this).data('id'));
        $('#edit-quiz-name').val($(this).data('name'));
        $('#edit-quiz-date').val($(this).data('date'));
        $('#edit-quiz-duration').val($(this).data('duration'));
        $('#edit-quiz-class').val($(this).data('class-id'));
        $('#edit-quiz-status').val($(this).data('status'));
        $('#edit-quiz-error').addClass('d-none');
        $('#editQuizModal').modal('show');
    });
    
    //ediT Qz - Submit
    $('#editQuizForm').on('submit', function(e) {
        e.preventDefault();
        
           const id = $('#edit-quiz-id').val();
           const formData = $(this).serialize();
          const $submitBtn = $('#edit-quiz-btn');
           const $errorDiv = $('#edit-quiz-error');
        
        $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Updating...');
        $errorDiv. addClass('d-none');
        
        $.ajax({
            url: '/admin/quizzes/' + id,
            method: 'POST',
            data: formData + '&_method=PUT',
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function(response) {
                if(response.success) {
                    $('#editQuizModal').modal('hide');
                    
                    const $row = $('tr[data-id="' + id + '"]');
                    $row.find('.quiz-name').text(response.quiz.quiz_name);
                    $row.find('.quiz-date').attr('data-date', response.quiz.quiz_date).text(formatDate(response.quiz.quiz_date));
                    $row. find('.quiz-duration').html(`<span class="badge bg-secondary">${response.quiz.duration} min</span>`);
                    
                    const statusBadge = response.quiz.status === 'active' 
                        ? '<span class="badge bg-success">Active</span>' 
                        : '<span class="badge bg-danger">Inactive</span>';
                    $row.find('.quiz-status').html(statusBadge);
                    
                    // Update edit button data
                    const $editBtn = $row.find('. edit-quiz');
                    $editBtn.data('name', response.quiz.quiz_name);
                    $editBtn.data('date', response.quiz.quiz_date);
                    $editBtn.data('duration', response.quiz.duration);
                    $editBtn. data('class-id', response. quiz.class_id);
                    $editBtn.data('status', response.quiz.status);
                    
                    showAlert('success', 'Quiz updated successfully!');
                }
            },
            error: function(xhr) {
                handleError(xhr, '#edit-quiz-error');
            },
            complete: function() {
                $submitBtn.prop('disabled', false).html('Update Quiz');
            }
        });
    });
    
    
    $(document).on('click', '.delete-quiz', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const $row = $('tr[data-id="' + id + '"]');
        
        if(! confirm(`Are you sure you want to delete "${name}"?  This will also delete all questions. `)) {
            return;
        }
        
        $. ajax({
            url: '/admin/quizzes/' + id,
            method: 'POST',
            data: {_method: 'DELETE', _token: $('meta[name="csrf-token"]').attr('content')},
            success: function(response) {
                if(response.success) {
                    $row.fadeOut(300, function() {
                        $(this).remove();
                        
                        if($('#quizzes-table tbody tr').length === 0) {
                            $('#quizzes-table tbody').html('<tr><td colspan="8" class="text-center">No quizzes found</td></tr>');
                        } else {
                            $('#quizzes-table tbody tr').each(function(index) {
                                $(this).find('td: first').text(index + 1);
                            });
                        }
                    });
                    
                    showAlert('success', 'Quiz deleted successfully!');
                }
            },
            error: function(xhr) {
                showAlert('danger', xhr.responseJSON?.message || 'Failed to delete quiz');
            }
        });
    });
    
    
    function showAlert(type, message) {
        const alert = `<div class="alert alert-${type} alert-dismissible fade show">${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
        $('. container > .alert').remove();
        $('.container').prepend(alert);
        setTimeout(() => $('.alert').fadeOut(300, function() { $(this).remove(); }), 3000);
    }
    
    function handleError(xhr, errorDiv) {
        const errors = xhr.responseJSON?.errors || {};
        let msg = '<ul class="mb-0">';
        if (Object.keys(errors).length > 0) {
            Object.values(errors).forEach(e => msg += `<li>${e[0]}</li>`);
        } else {
            msg += `<li>${xhr.responseJSON?.message || 'An error occurred'}</li>`;
        }
        msg += '</ul>';
        $(errorDiv).html(msg).removeClass('d-none');
    }
    
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
    }
});
</script>
@endpush