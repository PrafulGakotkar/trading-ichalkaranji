<?php

namespace App\Models;

use App\Models\CommonModal;

class Installation extends CommonModal {
    public static function checkAndCreateTable()
    {
        $createdTables = [];

    //     try {
    //         # Enquiry Table
    //         if (!$this->db->tableExists('enquiry_table')) {
    //             $sql1 = "CREATE TABLE IF NOT EXISTS enquiry_table (
    //                 enq_id INT AUTO_INCREMENT PRIMARY KEY,
    //                 enq_nable_type TINYINT(1) NOT NULL,
    //                 enquiry_type TINYINT(1)  NOT NULL DEFAULT 1  COMMENT '1 = From Marketing, 2 = Walk In, 3 = Direct From Client',
    //                 enq_lab INT NOT NULL,
    //                 enq_party INT NOT NULL,
    //                 enq_contact_person VARCHAR(30) NOT NULL,
    //                 enq_contact_phone VARCHAR(15) NOT NULL,
    //                 enq_gst TINYINT(1) NOT NULL,
    //                 enq_remark VARCHAR(500),
    //                 enq_timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    //                 enquiry_date DATE NOT NULL,
    //                 enquiry_by INT NOT NULL,
    //                 enquiry_status TINYINT(1) DEFAULT 1
    //             )";
    //             $this->db->query($sql1);
    //             $createdTables[] = 'enquiry_table';
    //         } 
    //     } catch (\Exception $e) {
    //         log_message('error', 'Error creating tables: ' . $e->getMessage());
    //     }

    //     return $createdTables;
    // }
    }
}

