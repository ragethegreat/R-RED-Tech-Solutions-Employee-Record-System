<?php include('header.php'); ?>
<?php include('dbcon.php'); ?>
        

        <div class ="box1">
        <h2>RECORDS</h2>
        <button class="btn btn-primary float-end"data-bs-toggle="modal" data-bs-target="#exampleModal">ADD EMPLOYEE</button>
        </div>
        <table class="table table-hover table-border table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Age</th>
                <th>Position</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php

            $query = "SELECT * FROM `students`";

            $result = mysqli_query($connection, $query);

            if(!$result){
                die("query Failed".mysqli_error($connection));
            }
            else{
                
                while($row = mysqli_fetch_assoc($result)){
                    ?>
            <tr>
                <td><?php echo $row['id'];?></td>
                <td><?php echo $row['first_name'];?></td>
                <td><?php echo $row['last_name'];?></td>
                <td><?php echo $row['age'];?></td>
                <td><?php echo $row['course'];?></td>
                <td><a href="update_page_1.php?id=<?php echo $row['id'];?>" class="btn btn-success">Update</td>
                <td><a href="delete_page_1.php?id=<?php echo $row['id'];?>" class="btn btn-danger">Delete</td>

            </tr>            
                    <?php
                }
            }
            ?>
        </tbody>
    </table>

    <?php

        if(isset($_GET['message'])){
            echo "<h6 style ='color: red'>".$_GET['message']."</h6>";
        }
    ?>

      <?php

        if(isset($_GET['insert_msg'])){
           echo "<h6 style ='color: green'>".$_GET['insert_msg']."</h6>";
        }
    ?>

        <?php

        if(isset($_GET['update_msg'])){
           echo "<h6 style ='color: green'>".$_GET['update_msg']."</h6>";
        }
    ?>

    <?php

        if(isset($_GET['delete_msg'])){
           echo "<h6 style ='color: red'>".$_GET['delete_msg']."</h6>";
        }
    ?>


<!-- Modal -->

 <form action="insert_date.php" method="post">
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Record</h5>
        <button type="button" class="btn ms-auto" data-bs-dismiss="modal" aria-label="Close" style="font-size: 1.5rem; line-height: 1;">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">   
       
            <div class="form=group">
                <label for="f_name">First Name</label>
                <input type="text" name="f_name" class="form-control">
             </div>
             <div class="form=group">
                <label for="l_name">Last Name</label>
                <input type="text" name="l_name" class="form-control">
             </div>
             <div class="form=group">
                <label for="age">Age</label>
                <input type="text" name="age" class="form-control">
             </div>
             <div class="form=group">
                <label for="course">Position</label>
                <input type="text" name="course" class="form-control">
             </div>
       
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <input type="submit" class="btn btn-success" name="add_record" value="ADD">
      </div>
    </div>
  </div>
</div>
 </form>
<?php include('footer.php');?>