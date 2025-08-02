<select class="form-control" name="category" id="category">
    <option value="">Select Category</option>
    <?php include("./common/dbcon.php");
    $query = "SELECT * FROM category";
    $result = $conn->query($query);
    foreach ($result as $row) {
        $name = ucfirst($row['name']);
        $id = $row['id'];
        echo "<option value='$id'>$name</option>";
    }

    ?>
    
</select>