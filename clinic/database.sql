CREATE DATABASE myclinic;
CREATE TABLE `myclinic`.`patients` (`patient_id` INT(10) NOT NULL AUTO_INCREMENT , 
`firstname` VARCHAR(100) NOT NULL ,
               `lastname` VARCHAR(100) NOT NULL ,
`email` VARCHAR(100) NOT NULL ,
 `password` VARCHAR(200) NOT NULL ,
 `secret` VARCHAR(200) NOT NULL , 
 `registration_date` DATETIME NOT NULL , 
`role` VARCHAR(100) NOT NULL ,
 PRIMARY KEY (`patient_id`)) ENGINE = InnoDB;
CREATE TABLE `myclinic`.`doctors` (`doctor_id` INT(10) NOT NULL AUTO_INCREMENT , 
`firstname` VARCHAR(100) NOT NULL ,
               `lastname` VARCHAR(100) NOT NULL ,
`email` VARCHAR(100) NOT NULL ,
 `password` VARCHAR(200) NOT NULL ,
 `secret` VARCHAR(200) NOT NULL , 
 `registration_date` DATETIME NOT NULL , 
`role` VARCHAR(100) NOT NULL , 
 PRIMARY KEY (`doctor_id`)) ENGINE = InnoDB;
CREATE TABLE `myclinic`.`receptionists` (`reception_id` INT(10) NOT NULL AUTO_INCREMENT , 
`firstname` VARCHAR(100) NOT NULL ,
               `lastname` VARCHAR(100) NOT NULL ,
`email` VARCHAR(100) NOT NULL ,
 `password` VARCHAR(200) NOT NULL ,
 `secret` VARCHAR(200) NOT NULL , 
 `registration_date` DATETIME NOT NULL , 
`role` VARCHAR(100) NOT NULL , 
 PRIMARY KEY (`reception_id`)) ENGINE = InnoDB;
CREATE TABLE `myclinic`.`labtechnicians` (`technician_id` INT(10) NOT NULL AUTO_INCREMENT , 
`firstname` VARCHAR(100) NOT NULL ,
               `lastname` VARCHAR(100) NOT NULL ,
`email` VARCHAR(100) NOT NULL ,
 `password` VARCHAR(200) NOT NULL ,
 `secret` VARCHAR(200) NOT NULL , 
 `registration_date` DATETIME NOT NULL , 
`role` VARCHAR(100) NOT NULL , 
 PRIMARY KEY (`technician_id`)) ENGINE = InnoDB;
CREATE TABLE `myclinic`.`pharmacists` (`pharmacy_id` INT(10) NOT NULL AUTO_INCREMENT , 
`firstname` VARCHAR(100) NOT NULL ,
               `lastname` VARCHAR(100) NOT NULL ,
`email` VARCHAR(100) NOT NULL ,
 `password` VARCHAR(200) NOT NULL ,
 `secret` VARCHAR(200) NOT NULL , 
 `registration_date` DATETIME NOT NULL , 
`role` VARCHAR(100) NOT NULL , 
 PRIMARY KEY (`pharmacy_id`)) ENGINE = InnoDB;
CREATE TABLE `myclinic`.`Loggedin` (`login_id` INT(10) NOT NULL AUTO_INCREMENT , 
   `email` VARCHAR(100) NOT NULL,
`role` VARCHAR(100) NOT NULL ,
 `login_date` DATETIME NOT NULL ,

 PRIMARY KEY (`login_id`)) ENGINE = InnoDB;
CREATE TABLE `myclinic`.`adminstrator` (`adminid` INT(10) NOT NULL AUTO_INCREMENT , 
   `firstname` VARCHAR(100) NOT NULL ,
               `lastname` VARCHAR(100) NOT NULL ,
`email` VARCHAR(100) NOT NULL ,
 `password` VARCHAR(200) NOT NULL ,
 `secret` VARCHAR(200) NOT NULL , 
 `registration_date` DATETIME NOT NULL , 
`role` VARCHAR(100) NOT NULL , 
 PRIMARY KEY (`adminid`)) ENGINE = InnoDB;
CREATE TABLE `myclinic`.`personal_details` 
    ( `profile_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
            `firstname` VARCHAR(100) NOT NULL ,
               `lastname` VARCHAR(100) NOT NULL ,
         `email` VARCHAR(50) NOT NULL ,
       `gender` VARCHAR(50) NOT NULL ,
          `date_of_birth` VARCHAR(50) NOT NULL ,
      `mobile_number` VARCHAR(15) NOT NULL ,
         `city` VARCHAR(100) NOT NULL ,
         `location` VARCHAR(100) NOT NULL ,
        `post_date` DATETIME NOT NULL ,
        PRIMARY KEY (`profile_id`)) ENGINE = InnoDB;
    CREATE TABLE `myclinic`.`clerks` (`clerk_id` INT(10) NOT NULL AUTO_INCREMENT , 
`firstname` VARCHAR(100) NOT NULL ,
               `lastname` VARCHAR(100) NOT NULL ,
`email` VARCHAR(100) NOT NULL ,
 `password` VARCHAR(200) NOT NULL ,
 `secret` VARCHAR(200) NOT NULL , 
 `registration_date` DATETIME NOT NULL , 
`role` VARCHAR(100) NOT NULL ,
 PRIMARY KEY (`clerk_id`)) ENGINE = InnoDB;
    CREATE TABLE `myclinic`.`locked` (`locked_id` INT(10) NOT NULL AUTO_INCREMENT , 
      `firstname` VARCHAR(100) NOT NULL ,
               `lastname` VARCHAR(100) NOT NULL ,
   `email` VARCHAR(100) NOT NULL,
`role` VARCHAR(100) NOT NULL ,
 `registration_date` DATETIME NOT NULL ,
 `locked_date` DATETIME NOT NULL ,
 PRIMARY KEY (`locked_id`)) ENGINE = InnoDB;
    CREATE TABLE `myclinic`.`patients_queue` 
    ( `queue_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
      `patient_id` INT(5) NOT NULL,
            `date_of_birth` VARCHAR(50) NOT NULL ,
       `gender` VARCHAR(50) NOT NULL ,
      `mobile_number` VARCHAR(15) NOT NULL ,
         `location` VARCHAR(100) NOT NULL ,
                  `type_of_service` VARCHAR(100) NOT NULL ,
                  `patient_type` VARCHAR(100) NOT NULL ,
`room_number` INT(5) NOT NULL,
        `processed_date` DATETIME NOT NULL ,
        PRIMARY KEY (`queue_id`),
 FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)

        ) ENGINE = InnoDB;
  CREATE TABLE `myclinic`.`patients_visit_records` 
    ( `visitor_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
      `patient_id` INT(5) NOT NULL,
            `date_of_birth` VARCHAR(50) NOT NULL ,
       `gender` VARCHAR(50) NOT NULL ,
      `mobile_number` VARCHAR(15) NOT NULL ,
         `location` VARCHAR(100) NOT NULL ,
                  `type_of_service` VARCHAR(100) NOT NULL ,
                  `patient_type` VARCHAR(100) NOT NULL ,
        `processed_date` DATETIME NOT NULL ,
        PRIMARY KEY (`visitor_id`),
         FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)
) ENGINE = InnoDB;
    CREATE TABLE `myclinic`.`messages` (`message_id` INT(10) NOT NULL AUTO_INCREMENT , 
`sender` VARCHAR(100) NOT NULL ,
`receiver` VARCHAR(100) NOT NULL ,
 `message` VARCHAR(200) NOT NULL ,
 `status` VARCHAR(200) NOT NULL , 
 `post_date` DATETIME NOT NULL , 
 PRIMARY KEY (`message_id`)) ENGINE = InnoDB;
CREATE TABLE `myclinic`.`reply` (`reply_id` INT(10) NOT NULL AUTO_INCREMENT ,  
  `message_id` INT(10) NOT NULL, 
 `reply` VARCHAR(200) NOT NULL,
 `reply_date` DATETIME NOT NULL,
 PRIMARY KEY (`reply_id`),
 FOREIGN KEY (`message_id`) REFERENCES messages(`message_id`)
) ENGINE = InnoDB;
 CREATE TABLE `myclinic`.`appointments` 
    ( `appointment_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
            `doctor_id` INT(5) NOT NULL,
      `patient_id` INT(5) NOT NULL,
            `date_of_birth` VARCHAR(50) NOT NULL ,
       `gender` VARCHAR(50) NOT NULL ,
      `mobile_number` VARCHAR(15) NOT NULL ,
         `location` VARCHAR(100) NOT NULL ,
                  `service` VARCHAR(100) NOT NULL ,
               `reason` VARCHAR(200) NOT NULL ,
                                    `status` VARCHAR(100) NOT NULL,
        `booking_date` DATETIME NOT NULL ,
        PRIMARY KEY (`appointment_id`),
         FOREIGN KEY (`doctor_id`) REFERENCES doctors(`doctor_id`),
 FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)
        ) ENGINE = InnoDB;
    CREATE TABLE `myclinic`.`schedules` 
    ( `schedule_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
            `doctor_id` INT(5) NOT NULL,
            `patient_id` INT(5) NOT NULL,
            `doctor_contact` VARCHAR(10) NOT NULL,
     `scheduled_date` DATE NOT NULL,
`scheduled_time` TIME NOT NULL,
            `room_number` INT(5) NOT NULL,
        `processed_date` DATETIME NOT NULL ,
        PRIMARY KEY (`schedule_id`),
        FOREIGN KEY (`doctor_id`) REFERENCES doctors(`doctor_id`),
         FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)

        ) ENGINE = InnoDB;
     CREATE TABLE `myclinic`.`re_schedules` 
    ( `reschedule_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
              `doctor_id` INT(5) NOT NULL,
                          `patient_id` INT(5) NOT NULL,

     `scheduled_date` DATE NOT NULL,
`scheduled_time` TIME NOT NULL,
        `processed_date` DATETIME NOT NULL ,
        PRIMARY KEY (`reschedule_id`),
 FOREIGN KEY (`doctor_id`) REFERENCES doctors(`doctor_id`),
          FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)

        ) ENGINE = InnoDB;
     CREATE TABLE `myclinic`.`patient_details` 
    ( `details_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
                          `patient_id` INT(5) NOT NULL,
                                                    `age` INT(5) NOT NULL,
                          `weight` INT(5) NOT NULL,
                          `height` INT(5) NOT NULL,
                                                    `blood_pressure` VARCHAR(10) NOT NULL,
        PRIMARY KEY (`details_id`),
        `processed_date` DATETIME NOT NULL ,
          FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)
        ) ENGINE = InnoDB;
     CREATE TABLE `myclinic`.`consultations` 
    ( `consultation_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
        `diagnosis` VARCHAR(100) NOT NULL,
        `treatment` VARCHAR(100) NOT NULL,
                          `patient_id` INT(5) NOT NULL,
                                                    `consultation_date` DATE NOT NULL,
                          `weight` INT(5) NOT NULL,
                          `height` INT(5) NOT NULL,
                                                    `blood_pressure` VARCHAR(10) NOT NULL,

        PRIMARY KEY (`consultation_id`),
        `processed_date` DATETIME NOT NULL ,
         FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)
        ) ENGINE = InnoDB;
 CREATE TABLE `myclinic`.`patients_labdetails` 
    ( `test_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
      `patient_id` INT(5) NOT NULL,
            `test_name` VARCHAR(50) NOT NULL ,
       `results` VARCHAR(50) NOT NULL ,
        `processed_date` DATETIME NOT NULL ,
        PRIMARY KEY (`test_id`),
         FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)
) ENGINE = InnoDB;
    CREATE TABLE `myclinic`.`bills` 
    ( `bill_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
      `patient_id` INT(5) NOT NULL,
            `amount` INT(5) NOT NULL ,
       `type_of_service` VARCHAR(50) NOT NULL ,
        `processed_date` DATETIME NOT NULL ,
        PRIMARY KEY (`bill_id`),
         FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)
) ENGINE = InnoDB;
    CREATE TABLE `myclinic`.`medicines` 
    ( `medicine_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
      `patient_id` INT(5) NOT NULL,
            `medicine_name` VARCHAR(50) NOT NULL ,
       `purpose` VARCHAR(50) NOT NULL ,
              `dosage` INT(5) NOT NULL ,
        `date` DATE NOT NULL ,
        `processed_date` DATETIME NOT NULL ,
        PRIMARY KEY (`medicine_id`),
         FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)
) ENGINE = InnoDB;
CREATE TABLE `myclinic`.`prescriptions` 
    ( `prescription_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
      `patient_id` INT(5) NOT NULL,
            `duration` VARCHAR(50) NOT NULL ,
       `total` VARCHAR(50) NOT NULL ,
              `instructions` VARCHAR(200) NOT NULL ,
        `date` DATE NOT NULL ,
        `processed_date` DATETIME NOT NULL ,
        PRIMARY KEY (`prescription_id`),
         FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)
) ENGINE = InnoDB;
    CREATE TABLE `myclinic`.`disease_cases` 
    ( `case_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
      `patient_id` INT(5) NOT NULL,
            `case_name` VARCHAR(50) NOT NULL ,
              `case_description` VARCHAR(200) NOT NULL ,
        `date` DATE NOT NULL ,
        `processed_date` DATETIME NOT NULL ,
        PRIMARY KEY (`case_id`),
         FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)
) ENGINE = InnoDB;
      CREATE TABLE `myclinic`.`payments` 
    ( `payment_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
      `patient_id` INT(5) NOT NULL,
                  `payment_method` VARCHAR(150) NOT NULL ,
                        `total_amount` INT(5) NOT NULL ,
        `date` DATE NOT NULL ,
         `processed_date` DATETIME NOT NULL ,
        PRIMARY KEY (`payment_id`),
         FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)
) ENGINE = InnoDB;
      CREATE TABLE `myclinic`.`bill_records` 
    ( `billrecord_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
      `patient_id` INT(5) NOT NULL,
            `amount` INT(5) NOT NULL ,
       `type_of_service` VARCHAR(50) NOT NULL ,
        `processed_date` DATETIME NOT NULL ,
        PRIMARY KEY (`billrecord_id`),
         FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)
) ENGINE = InnoDB;
      CREATE TABLE `myclinic`.`payments_records` 
    ( `payment_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
      `patient_id` INT(5) NOT NULL,
                  `payment_method` VARCHAR(150) NOT NULL ,
                        `total_amount` INT(5) NOT NULL ,
        `date` DATE NOT NULL ,
         `processed_date` DATETIME NOT NULL ,
        PRIMARY KEY (`payment_id`),
         FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)
) ENGINE = InnoDB;
 CREATE TABLE `myclinic`.`medicines_dispersion` 
    ( `dispersion_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
      `patient_id` INT(5) NOT NULL,
            `status` VARCHAR(50) NOT NULL ,
        `processed_date` DATETIME NOT NULL ,
        PRIMARY KEY (`dispersion_id`),
         FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)
) ENGINE = InnoDB;    
 CREATE TABLE `myclinic`.`medicines_records` 
    ( `medicine_id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT ,
      `patient_id` INT(5) NOT NULL,
            `medicine_name` VARCHAR(50) NOT NULL ,
       `purpose` VARCHAR(50) NOT NULL ,
              `dosage` INT(5) NOT NULL ,
        `date` DATE NOT NULL ,
        `processed_date` DATETIME NOT NULL ,
        PRIMARY KEY (`medicine_id`),
         FOREIGN KEY (`patient_id`) REFERENCES patients(`patient_id`)
) ENGINE = InnoDB;

