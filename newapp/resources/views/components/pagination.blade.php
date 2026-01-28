<div class="pagination" 
    @if(!empty($id)) id="{{ $id }}" @endif 
    @if(isset($rowsPerPage)) data-rows-per-page="{{ $rowsPerPage }}" @endif>
</div>
