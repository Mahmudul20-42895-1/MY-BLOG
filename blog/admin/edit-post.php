<?php
    include 'partials/header.php';

?>
<section class="form__section">
    <div class="container form__section-container">
        <h2> edit Post </h2>
        
        <form action="" enctype="multipart/form-data">
            <input type="text" placeholder="Title">
            <select name="" id="">
                <option value="1">Single Photoshoot</option>
                <option value="1">Wedding Photoshoot</option>
                <option value="1">Pre-Wedding Photoshoot</option>
                <option value="1">Post-Wedding Photoshoot</option>
                <option value="1">Couple Photoshoot</option>
            </select>
             <textarea name="" id="" rows="10" placeholder="Body"></textarea>
            <div class="form__controlinline">
                <input type="checkbox" id="is_featured" checked>
                <label for="is_featured"> Featured</label>

            </div>
            <div class="form__control">
                <label for="thumbnail"> Change Thumbnail</label>
                <input type="file" name="" id="thumbnail">

            </div>
        
            <button type="submit" class="btn">Update Post</button>
            
        </form>
    </div>
</section>
<?php
 include '../partials/footer.php';
 ?>