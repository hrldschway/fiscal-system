<div>
    <button wire:click="confirmDelete({{ $task->id }})" form="deleteTask" type="submit" class="text-theme-6 flex items-center">
        <i data-feather="trash" class="w-6 h-6 ml-5 mr-2"></i>Delete Task
    </button>  
</div>

@push('scripts')
<script>
    window.addEventListener('swal:confirmDelete', event => {
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes!",
            cancelButtonText: "No, cancel!",
            reverseButtons: true
        }).then(function(result) {
            if(result.value) {
                @this.removeTask(event.detail.taskId);
                // console.log(@this.removeTask(event.detail.taskId));
            }
        });
    });
</script>
@endpush
