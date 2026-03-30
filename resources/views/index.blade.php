<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Form</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="form-container">
    <h2>Student Form</h2>

    <form action="#" method="POST">
        
        <label>Full Name</label>
        <input type="text" name="name" >

        <label>Email</label>
        <input type="email" name="email" >

        <label>Phone</label>
        <input type="tel" name="phone"  maxlength="10">

        <label>Gender</label>
        <select name="gender">
            <option value="">Select</option>
            <option>Male</option>
            <option>Female</option>
        </select>

        <label>Course</label>
        <input type="text" name="course">

        <label>Message</label>
        <textarea name="message" rows="3"></textarea>

        <button type="submit">Submit</button>
    </form>
</div>

</body>

</html>