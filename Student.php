<?php
require_once __DIR__ . '/../config/database.php';

class Student {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    // Generate unique registration number (Tanzanian format)
    public static function generateRegNumber($schoolType = 'PS') {
        $year = date('Y');
        $prefix = ($schoolType === 'primary') ? 'PS' : 'SS';
        
        // Get last number from database
        $db = getDB();
        $stmt = $db->prepare("SELECT registration_number FROM students 
                              WHERE registration_number LIKE ? 
                              ORDER BY id DESC LIMIT 1");
        $stmt->execute(["TZ/{$prefix}/{$year}/%"]);
        $last = $stmt->fetch();
        
        if ($last) {
            $parts = explode('/', $last['registration_number']);
            $lastNum = intval(end($parts));
            $newNum = str_pad($lastNum + 1, 5, '0', STR_PAD_LEFT);
        } else {
            $newNum = '00001';
        }
        
        return "TZ/{$prefix}/{$year}/{$newNum}";
    }
    
    // Create new student
    public function create($data) {
        $sql = "INSERT INTO students (registration_number, full_name, date_of_birth, gender, 
                class, stream, school_id, parent_name, parent_phone, parent_email, address, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['registration_number'],
            $data['full_name'],
            $data['date_of_birth'],
            $data['gender'],
            $data['class'],
            $data['stream'],
            $data['school_id'],
            $data['parent_name'],
            $data['parent_phone'],
            $data['parent_email'],
            $data['address'],
            $data['status'] ?? 'active'
        ]);
    }
    
    // Get all students with pagination
    public function getAll($limit = 20, $offset = 0, $search = '') {
        if ($search) {
            $sql = "SELECT s.*, sc.school_name, sc.district, sc.region 
                    FROM students s
                    LEFT JOIN schools sc ON s.school_id = sc.id
                    WHERE s.full_name LIKE ? OR s.registration_number LIKE ?
                    ORDER BY s.created_at DESC
                    LIMIT ? OFFSET ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(["%$search%", "%$search%", $limit, $offset]);
        } else {
            $sql = "SELECT s.*, sc.school_name, sc.district, sc.region 
                    FROM students s
                    LEFT JOIN schools sc ON s.school_id = sc.id
                    ORDER BY s.created_at DESC
                    LIMIT ? OFFSET ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$limit, $offset]);
        }
        
        return $stmt->fetchAll();
    }
    
    // Count total students
    public function getTotalCount($search = '') {
        if ($search) {
            $sql = "SELECT COUNT(*) as total FROM students 
                    WHERE full_name LIKE ? OR registration_number LIKE ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(["%$search%", "%$search%"]);
        } else {
            $sql = "SELECT COUNT(*) as total FROM students";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        }
        
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    // Search student by registration number (exact match)
    public function findByRegNumber($regNumber) {
        $sql = "SELECT s.*, sc.school_name, sc.district, sc.region 
                FROM students s
                LEFT JOIN schools sc ON s.school_id = sc.id
                WHERE s.registration_number = ?
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$regNumber]);
        return $stmt->fetch();
    }
    
    // Get student by ID
    public function findById($id) {
        $sql = "SELECT s.*, sc.school_name 
                FROM students s
                LEFT JOIN schools sc ON s.school_id = sc.id
                WHERE s.id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Update student
    public function update($id, $data) {
        $sql = "UPDATE students SET 
                full_name = ?, date_of_birth = ?, gender = ?, 
                class = ?, stream = ?, school_id = ?, 
                parent_name = ?, parent_phone = ?, parent_email = ?, 
                address = ?, status = ?
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['full_name'],
            $data['date_of_birth'],
            $data['gender'],
            $data['class'],
            $data['stream'],
            $data['school_id'],
            $data['parent_name'],
            $data['parent_phone'],
            $data['parent_email'],
            $data['address'],
            $data['status'],
            $id
        ]);
    }
    
    // Delete student (soft delete)
    public function delete($id) {
        $sql = "UPDATE students SET status = 'inactive' WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    // Get all schools
    public function getAllSchools() {
        $sql = "SELECT * FROM schools ORDER BY school_name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>