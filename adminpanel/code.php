<?php
    require 'includes/auth.php';
    include('../config.php');

    // Validate and store an uploaded product image. Returns the saved file name, or null.
    function save_product_image($file) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, array('png','jpg','jpeg'), true) || getimagesize($file['tmp_name']) === false) {
            return null;
        }
        $filename = time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
        return move_uploaded_file($file['tmp_name'], 'uploads/product/'.$filename) ? $filename : null;
    }

    if(isset($_POST['product_update']))
    {
        $product_id = (int)$_POST['product_id'];
        $old_image = basename($_POST['old_image']);
        $new_image = null;

        if($_FILES['image']['name'] != '')
        {
            $new_image = save_product_image($_FILES['image']);
            if($new_image === null)
            {
                $_SESSION['status'] = "You are allowed with only jpg, png, jpeg Image";
                header("Location: product-edit.php?prod_id=".$product_id);
                exit(0);
            }
        }
        $update_filename = $new_image ?? $old_image;

        $query = "UPDATE products SET category_id=?, name=?, small_description=?, long_description=?, price=?, offerprice=?, tax=?, quantity=?, weight=?, image=?, status=? WHERE id=?";
        $query_run = db_exec($con, $query, 'issssssssssi', [
            $_POST['category_id'], $_POST['name'], $_POST['small_description'], $_POST['long_description'],
            $_POST['price'], $_POST['offerprice'], $_POST['tax'], $_POST['quantity'], $_POST['weight'],
            $update_filename, $_POST['status'], $product_id
        ]);

        if($query_run)
        {
            if($new_image !== null && $old_image !== '' && file_exists('uploads/product/'.$old_image))
            {
                unlink('uploads/product/'.$old_image);
            }
            $_SESSION['status'] = "Product Updated Successfully";
        }
        else
        {
            if($new_image !== null) unlink('uploads/product/'.$new_image);
            $_SESSION['status'] = "Product Not Updated.!";
        }
        header("Location: product-edit.php?prod_id=".$product_id);
        exit(0);
    }

    if(isset($_POST['product_save']))
    {
        $filename = save_product_image($_FILES['image']);
        if($filename === null)
        {
            $_SESSION['status'] = "You are allowed with only jpg, png, jpeg Image";
            header("Location: product-add.php");
            exit(0);
        }

        $query = "INSERT INTO products (category_id, name, small_description, long_description, price, offerprice, tax, quantity, weight, image, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $query_run = db_exec($con, $query, 'issssssssss', [
            $_POST['category_id'], $_POST['name'], $_POST['small_description'], $_POST['long_description'],
            $_POST['price'], $_POST['offerprice'], $_POST['tax'], $_POST['quantity'], $_POST['weight'],
            $filename, $_POST['status']
        ]);

        if($query_run)
        {
            $_SESSION['status'] = "Product Added Successfully";
        }
        else
        {
            unlink('uploads/product/'.$filename);
            $_SESSION['status'] = "Something went wrong.!";
        }
        header("Location: product-add.php");
        exit(0);
    }

    if(isset($_POST['category_save']))
    {
        $trending = isset($_POST['trending']) ? '1' : '0';
        $status = isset($_POST['status']) ? '1' : '0';

        $cate_query_run = db_exec($con, "INSERT INTO categories (name,description,trending,status) VALUES (?, ?, ?, ?)", 'ssss', [$_POST['name'], $_POST['description'], $trending, $status]);
        if($cate_query_run)
        {
            $_SESSION['status'] = "Category Inserted Successfully";
            header("Location: category.php");
        }
        else
        {
            $_SESSION['status'] = "Category Insertion Failed.!";
            header("Location: category.php");
        }
    }

    if(isset($_POST['category_update']))
    {
        $trending = isset($_POST['trending']) ? '1' : '0';
        $status = isset($_POST['status']) ? '1' : '0';

        $query_run = db_exec($con, "UPDATE categories SET name=?, description=?, trending=?, status=? WHERE id=?", 'ssssi', [$_POST['name'], $_POST['description'], $trending, $status, (int)$_POST['cate_id']]);

        if($query_run)
        {
            $_SESSION['status'] = "Category Updated Successfully";
            header("Location: category.php");
        }
        else
        {
            $_SESSION['status'] = "Category Updating Failed.!";
            header("Location: category.php");
        }
    }


    if(isset($_POST['check_Emailbtn']))
    {
        $checkemail_run = db_exec($con, "SELECT email FROM users WHERE email=?", 's', [$_POST['email']]);

        if(mysqli_num_rows(mysqli_stmt_get_result($checkemail_run)) > 0)
        {
            echo "already taken.!";
        }
        else
        {
            echo "It's Available";
        }
    }

    if(isset($_POST['addUser']))
    {
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirmpassword = $_POST['confirmpassword'];

        if($password == $confirmpassword)
        {
            $checkemail_run = db_exec($con, "SELECT email FROM users WHERE email=?", 's', [$email]);

            if(mysqli_num_rows(mysqli_stmt_get_result($checkemail_run)) > 0)
            {
                // Taken - Already exists
                $_SESSION['status'] = "Email is already taken.!";
                header("Location: registered.php");
                exit;
            }
            else
            {
                // Available - Record not found
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $user_query_run = db_exec($con, "INSERT INTO users (name,phone,email,password) VALUES (?, ?, ?, ?)", 'ssss', [$name, $phone, $email, $hash]);

                if($user_query_run)
                {
                    $_SESSION['status'] = "User Added Successfully";
                    header("Location: registered.php");
                }
                else
                {
                    $_SESSION['status'] = "User Registration Failed";
                    header("Location: registered.php");
                }
            }
        }
        else
        {
            $_SESSION['status'] = "Password and Confirm Password does not match";
            header("Location: registered.php");
        }

    }

    if(isset($_POST['updateUser']))
    {
        $user_id = (int)$_POST['user_id'];
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $role = $_POST['role'];

        // Empty password field means "keep the current password"
        if($password !== '')
        {
            $query_run = db_exec($con, "UPDATE users SET name=?, phone=?, email=?, password=?, role=? WHERE id=?", 'sssssi', [$name, $phone, $email, password_hash($password, PASSWORD_DEFAULT), $role, $user_id]);
        }
        else
        {
            $query_run = db_exec($con, "UPDATE users SET name=?, phone=?, email=?, role=? WHERE id=?", 'ssssi', [$name, $phone, $email, $role, $user_id]);
        }

        if($query_run)
        {
            $_SESSION['status'] = "User Updated Successfully";
            header("Location: registered.php");
        }
        else
        {
            $_SESSION['status'] = "User Updating Failed";
            header("Location: registered.php");
        }
    }

    if(isset($_POST['DeleteUserbtn']))
    {
        $query_run = db_exec($con, "DELETE FROM users WHERE id=?", 'i', [(int)$_POST['delete_id']]);

        if($query_run)
        {
            $_SESSION['status'] = "User Deleted Successfully";
            header("Location: registered.php");
        }
        else
        {
            $_SESSION['status'] = "User Deleting Failed";
            header("Location: registered.php");
        }
    }

    if(isset($_POST['cate_delete_btn']))
    {
        $query_run = db_exec($con, "DELETE FROM categories WHERE id=?", 'i', [(int)$_POST['cate_delete_id']]);

        if($query_run)
        {
            $_SESSION['status'] = "Category Deleted Successfully";
            header("Location: category.php");
        }
        else
        {
            $_SESSION['status'] = "Category Deleting Failed.!";
            header("Location: category.php");
        }
    }

    if(isset($_POST['prod_delete_btn']))
    {
        $query_run = db_exec($con, "DELETE FROM products WHERE id=?", 'i', [(int)$_POST['prod_delete_id']]);

        if($query_run)
        {
            $_SESSION['status'] = "Product Deleted Successfully";
            header("Location: product.php");
        }
        else
        {
            $_SESSION['status'] = "Product Deleting Failed.!";
            header("Location: product.php");
        }
    }
?>
