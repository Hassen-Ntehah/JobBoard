INSERT INTO categories (name, slug, icon) VALUES 
('Development', 'development', 'fa-solid fa-code'),
('Design', 'design', 'fa-solid fa-pen-nib'),
('Marketing', 'marketing', 'fa-solid fa-bullhorn'),
('Finance', 'finance', 'fa-solid fa-chart-line'),
('Sales', 'sales', 'fa-solid fa-handshake');

INSERT INTO skills (name) VALUES 
('PHP'), ('Laravel'), ('MySQL'), ('JavaScript'), ('React'), ('Vue.js'),
('UI/UX'), ('Figma'), ('SEO'), ('Copywriting');

-- Default admin
INSERT INTO users (first_name, last_name, email, password, role, is_verified) VALUES
('Admin', 'User', 'admin@jobboard.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);

-- Mock Recruiter and Jobseeker (password is 'password')
INSERT INTO users (first_name, last_name, email, password, role, is_verified) VALUES
('John', 'Recruiter', 'recruiter@jobboard.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'recruiter', 1),
('Jane', 'Seeker', 'seeker@jobboard.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'jobseeker', 1);

INSERT INTO companies (user_id, name, description, website, industry, company_size, location) VALUES
(2, 'TechCorp', 'Leading tech company.', 'https://techcorp.com', 'IT', '51-200', 'New York, NY');

INSERT INTO jobs (recruiter_id, company_id, category_id, title, slug, description, job_type, experience_level, location_type, status) VALUES
(2, 1, 1, 'Senior PHP Developer', 'senior-php-developer', 'We are looking for a Senior PHP Developer to join our team.', 'full-time', 'senior', 'remote', 'active');
