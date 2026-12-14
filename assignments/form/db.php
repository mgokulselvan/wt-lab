<?php
$manager = new MongoDB\Driver\Manager(
  getenv('MONGO_URI') ?: 'mongodb://mongo:27017'
);
$namespace = 'techclub.submissions';
