<?php
include "navbar.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <script>
        let aboutTab = document.querySelector('.navbar a[href="about.php"]');
            if (aboutTab) {
                aboutTab.style.display = "none"; // "About" tab ko hide kar diya
            }
    </script>
<style>
    .about-heading {
  font-size: 20px;
  font-weight: bold;
  color: #333;
  text-transform: uppercase;
  letter-spacing: 2px;
  border-bottom: 3px solid #007bff;
  display: inline-block;
  padding-bottom: 5px;
  margin-left: 30px;
  /* margin-top:80px; */
}.data{
    margin-left: 20px;
}.navbar {
    background-color: #333;
    padding: 10px;
    border-radius: 30px;
    text-align: center;
    margin-top:4px;
    position: fixed;
    top: 0; left: 0; width: 98.5%; background: black; color: white; padding: 10px; z-index: 1000;
}.navbar li{
    float:left;
    list-style:none;
    margin:4px 50%;
    
}

</style>
</head>
<body style="background-color:white;"><hr style="border: 1px solid black;margin-top:100px;">
<div>
    <h2 class="about-heading">About</h2>
    <table>
        <tr>
<td width="20%" style="padding-left: 30px; width: 200px; height: auto;" ><img src="https://images.unsplash.com/photo-1607237138185-eedd9c632b0b?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Y29sbGVnZSUyMGNhbXB1c3xlbnwwfHwwfHx8MA%3D%3D" alt="Photo is not available" height="300px" width="350px"></td>
<td width="80%" style="font-size: 15px;font-family: 'Poppins', sans-serif; text-align: justify; line-height: 1.4; margin: 0px;margin-right: 30px;">

    <div style="margin-right:40px;margin-left:6px;">It was the year 1991, when Shri Narayan Das Agrawal decided to fulfill the dream of his father,
     Late Shri Ganeshi Lal Agrawal, of establishing an institute for quality education for the people
      and the region & beyond. Our honorable Chancellor, Shri Narayan Das Agrawal established Sri Jagannath
       Prasad Ganeshi Lal Bajaj Charitable Trust Samiti in an attempt to make the holy city Mathura a recognized 
       destination for knowledge seekers from different spheres of life and parts of the country. This paved the
        way for the establishment of a significant milestone at the karmabhoomi of the versatile and wise
         Lord Krishna.</div></td>
        </tr>
        </table>
        </div>
        <hr style="border: 1px solid black;">
        <div style="display: flex; justify-content: center;">
    <img src="https://images.unsplash.com/photo-1562774053-701939374585?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8Y29sbGVnZXxlbnwwfHwwfHx8MA%3D%3D" 
        alt="Image" 
        style="width: 95%; height: auto; margin-left: auto; margin-right: auto; display: block;">
</div>
<div style="height:200px;">

</div>

</body>
</html>