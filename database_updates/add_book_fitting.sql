CREATE TABLE IF NOT EXISTS fitting_appointments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    item_id INT UNSIGNED DEFAULT NULL,
    staff_id INT UNSIGNED DEFAULT NULL,
    fitting_date DATE NOT NULL,
    fitting_time TIME NOT NULL,
    status ENUM('pending','approved','rejected','completed','cancelled') NOT NULL DEFAULT 'pending',
    notes TEXT DEFAULT NULL,
    staff_notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_fit_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_fit_item FOREIGN KEY (item_id) REFERENCES items(id) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_fit_staff FOREIGN KEY (staff_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE INDEX idx_fitting_customer ON fitting_appointments(customer_id);
CREATE INDEX idx_fitting_status ON fitting_appointments(status);
CREATE INDEX idx_fitting_schedule ON fitting_appointments(fitting_date, fitting_time);
