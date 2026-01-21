@extends('admin.layouts.app')

@section('title', 'Students')
@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Students</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createStudentModal">
            + Add Student
        </button>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-striped" id="students-table">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Class</th>
                        <th>Status</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr data-id="{{ $student->id }}">
                            <td>{{ $loop->iteration }}</td>
                            <td class="student-id">{{ $student->student_id }}</td>
                            <td class="student-name">{{ $student->name }}</td>
                            <td class="student-email">{{ $student->email }}</td>
                            <td class="student-class">
                                @if($student->class)
                                    <span class="badge bg-info">{{ $student->class->name }}</span>
                                  @else
                                      <span class="text-muted">N/A</span>
                                 @endif
                            </td>
                            <td class="student-status">
                                @if($student->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning edit-student"   data-id="{{ $student->id }}"    data-student-id="{{ $student->student_id }}" data-name="{{ $student->name }}"
                                        data-email="{{ $student->email }}"
                                        data-class-id="{{ $student->class_id }}"
                                        data-status="{{ $student->status }}">
                                    Edit
                                </button>

                                <button class="btn btn-sm btn-danger delete-student" 
                                        data-id="{{ $student->id }}"
                                        data-name="{{ $student->name }}">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr id="no-data-row">
                            <td colspan="7" class="text-center">No students found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Student -->
<div class="modal fade" id="createStudentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
               <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Add New Student</h5>
                     <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="createStudentForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Student ID <span class="text-danger">*</span></label>
                         <input type="text" name="student_id" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                         <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                             <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                             <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Class <span class="text-danger">*</span></label>
                            <select name="class_id" class="form-control" required>
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                     <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="active">Active</option>
                                   <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div id="create-error-message" class="alert alert-danger d-none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                       <button type="submit" class="btn btn-primary" id="create-submit-btn">Save Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Student  -->
<div class="modal fade" id="editStudentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Edit Student</h5>
                   <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editStudentForm">
                <input type="hidden" id="edit-student-id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">  Student ID <span class="text-danger">*</span></label>
                          <input type="text" id="edit-student-id-input" name="student_id" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"> Full Name <span class="text-danger">*</span></label>
                          <input type="text" id="edit-name" name="name" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"> Email <span class="text-danger">*</span></label>
                             <input type="email" id="edit-email" name="email" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">New Password (leave blank to keep)</label>
                            <input type="password" id="edit-password" name="password" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Class <span class="text-danger">*</span></label>
                            <select id="edit-class-id" name="class_id" class="form-control" required>
                                <option value="">Select Class</option>
                                 @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                              <label class="form-label">Status <span class="text-danger">*</span></label>
                              <select id="edit-status" name="status" class="form-control" required>
                                <option value="active">Active</option>
                                   <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div id="edit-error-message" class="alert alert-danger d-none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="edit-submit-btn">Update Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    
   //create student
    $('#createStudentForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
          const $submitBtn = $('#create-submit-btn');
        const $errorDiv = $('#create-error-message');
        
         $submitBtn. prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');
        $errorDiv.addClass('d-none');
        
        $.ajax({
            url: '{{ route("admin.students.store") }}',
             method: 'POST',
             data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                   if(response.success) {
                    
                      $('#createStudentModal').modal('hide');
                    
                    
                    $('#createStudentForm')[0].reset();
                    
                    
                    showAlert('success', 'Student created successfully!');
                    
                    
                    setTimeout(() => location.reload(), 1000);
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?. errors || {};
                let errorMessage = '<ul class="mb-0">';
                
                if (Object.keys(errors).length > 0) {
                      Object. values(errors).forEach(error => {
                        errorMessage += `<li>${error[0]}</li>`;
                    });
                } else {
                        errorMessage += `<li>${xhr.responseJSON?.message || 'Failed to create student'}</li>`;
                }
                
                  errorMessage += '</ul>';
                $errorDiv.html(errorMessage).removeClass('d-none');
            },
            complete: function() {
                $submitBtn.prop('disabled', false).html('Save Student');
            }
        });
    });
    

    
    $('.edit-student').on('click', function() {
        const id = $(this).data('id');
        const studentId = $(this).data('student-id');
        const name = $(this).data('name');
        const email = $(this).data('email');
        const classId = $(this).data('class-id');
          const status = $(this).data('status');
        
        
        $('#edit-student-id').val(id);
        $('#edit-student-id-input').val(studentId);
        $('#edit-name').val(name);
        $('#edit-email').val(email);
        $('#edit-class-id').val(classId);
        $('#edit-status').val(status);
        $('#edit-password').val('');
        $('#edit-error-message').addClass('d-none');
        
        
        $('#editStudentModal').modal('show');
    });
    
    $('#editStudentForm').on('submit', function(e) {
        e.preventDefault();
        
        const id = $('#edit-student-id').val();
        const formData = $(this).serialize();
          const $submitBtn = $('#edit-submit-btn');
        const $errorDiv = $('#edit-error-message');
        
        $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Updating...');
        $errorDiv. addClass('d-none');
        
        $.ajax({
            url: '/admin/students/' + id,
              method: 'POST',
               data: formData + '&_method=PUT',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if(response.success) {
                    
                    $('#editStudentModal').modal('hide');
                    
                    
                    const $row = $('tr[data-id="' + id + '"]');
                    $row.find('.student-id').text(response.student.student_id);
                      $row.find('.student-name').text(response.student.name);
                    $row.find('.student-email').text(response.student.email);
                    
                    
                    if(response.student.class) {
                        $row.find('.student-class').html(`<span class="badge bg-info">${response.student.class.name}</span>`);
                    }
                    
                   
                    const statusBadge = response.student.status === 'active'   ? '<span class="badge bg-success">Active</span>'   : '<span class="badge bg-danger">Inactive</span>';
                    $row.find('.student-status').html(statusBadge);
                    
                    
                     const $editBtn = $row.find('.edit-student');
                    $editBtn.data('student-id', response.student.student_id);
                     $editBtn.data('name', response. student.name);
                    $editBtn.data('email', response.student.email);
                      $editBtn.data('class-id', response.student.class_id);
                    $editBtn.data('status', response.student.status);
                    
                   
                    showAlert('success', 'Student updated successfully! ');
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?.errors || {};
                let errorMessage = '<ul class="mb-0">';
                
                if (Object. keys(errors).length > 0) {
                    Object.values(errors).forEach(error => {
                        errorMessage += `<li>${error[0]}</li>`;
                    });
                } else {
                    errorMessage += `<li>${xhr.responseJSON?.message || 'Failed to update student'}</li>`;
                }
                
                errorMessage += '</ul>';
                $errorDiv.html(errorMessage).removeClass('d-none');
            },
            complete: function() {
                $submitBtn.prop('disabled', false).html('Update Student');
            }
        });
    });
    
 
    //delete
    $(document).on('click', '.delete-student', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const $row = $('tr[data-id="' + id + '"]');
        
        if(! confirm(`Are you sure you want to delete ${name}?`)) {
            return;
        }
        
        $.ajax({
            url: '/admin/students/' + id,
            method: 'POST',
            data: {
                _method: 'DELETE',
                _token:  $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if(response. success) {
                    
                    $row.fadeOut(300, function() {
                        $(this).remove();
                        
                        
                        if($('#students-table tbody tr').length === 0) {
                            $('#students-table tbody').html('<tr id="no-data-row"><td colspan="7" class="text-center">No students found</td></tr>');
                        } else {
                         
                            $('#students-table tbody tr').each(function(index) {
                                $(this).find('td:first').text(index + 1);
                            });
                        }
                    });
                    
                    
                                 showAlert('success', 'Student deleted successfully!');
                }
            },
            error: function(xhr) {
                showAlert('danger', xhr.responseJSON?.message || 'Failed to delete student');
            }
        });
    });
    
    
    
    function showAlert(type, message) {
        const alertHtml = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
                          ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>  `;
        
        
        $('.container > .alert').remove(); 
        $('.container').prepend(alertHtml);
        
        setTimeout(() => {
            $('.alert').fadeOut(300, function() {
                $(this).remove();
            });
        }, 3000);
    }
});
</script>
@endpush