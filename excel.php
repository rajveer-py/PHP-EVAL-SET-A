<?php
include 'db.php';

header("content-type:text/csv");
header("content-disposition:attachment,filename=plant.csv");
$output=fopen("php://output","w");

fputcsv($output,['Plant name','bilogical name','category','price','availaible quanityt','Sunlight','Watering frequency',' Supplier email','Added date']);

