   <div class="modal fade" id="deleteCategory{{ $category->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
       aria-hidden="true">
       <div class="modal-dialog">
           <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
               @csrf
               @method('DELETE')
               <div class="modal-content">
                   <div class="modal-header">
                       <h5 class="modal-title" id="exampleModalLabel">Form Delete</h5>
                       <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                   </div>
                   <div class="modal-body">
                       Are you sure you want to delete "{{ $category->name }}"?
                   </div>
                   <div class="modal-footer">
                       <button type="submit" class="btn btn-danger">Delete</button>
                       <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Discard</button>
                   </div>
               </div>
           </form>
       </div>
   </div>
