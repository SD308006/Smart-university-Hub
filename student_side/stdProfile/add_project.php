<div class="stdpr-modal" id="projectModal">
    <div class="stdpr-modal-box">
        <h3>Add Portfolio Project</h3>

        <form method="POST" 
              action="save_project.php" 
              enctype="multipart/form-data">

            <label>Project Thumbnail</label>
            <input type="file" name="thumbnail" accept="image/*" required>

            <label>Project Title</label>
            <input type="text" name="title" required>

            <label>Description</label>
            <textarea name="description" required></textarea>

            <label>Project File (ZIP)</label>
            <input type="file" name="project_file" accept=".zip" required>

            <div class="stdpr-modal-actions">
                <button type="button" onclick="closeProjectModal()">Cancel</button>
                <button type="submit" class="stdpr-btn-fill">Save</button>
            </div>
        </form>
    </div>
</div>
