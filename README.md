# Student Feedback System

A professional, responsive, and real-time feedback collection platform built with Laravel. This system allows educational institutions to collect anonymous feedback from students regarding courses and teaching quality.

## 🚀 Features

- **Admin Dashboard**: Manage teachers, courses, and feedback questions.
- **Teacher Portal**: Create feedback sessions with custom timers, monitor live sessions, and view analytics.
- **Student Portal**: Access feedback forms via unique codes, submit anonymous responses, and view real-time countdown timers.
- **Real-time Countdown**: Students see a live timer on the feedback form; the session auto-expires when time is up.
- **Responsive Design**: Fully optimized for mobile, tablet, and desktop views.
- **Security**: Device-based tracking to prevent duplicate submissions while maintaining full anonymity.

## 🛠️ Technology Stack

- **Backend**: Laravel (PHP)
- **Frontend**: Blade, Vanilla CSS, JavaScript
- **Database**: MySQL
- **Icons**: FontAwesome 6

## 📦 Installation

1. **Clone the repository**:
   ```bash
   git clone https://github.com/yourusername/student-feedback-system.git
   cd student-feedback-system
   ```

2. **Install dependencies**:
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment**:
   - Copy `.env.example` to `.env`:
     ```bash
     cp .env.example .env
     ```
   - Update your database credentials and set `TIMEZONE=Asia/Karachi` in `.env`.

4. **Generate App Key**:
   ```bash
   php artisan key:generate
   ```

5. **Database Setup**:
   - Create a database named `feedback_system`.
   - Run migrations or import the provided `schema.sql`:
     ```bash
     php artisan migrate
     ```

6. **Serve the Application**:
   ```bash
   php artisan serve
   ```
   Or use XAMPP/Apache by placing the folder in `htdocs`.

## 📸 Screenshots

*(Add screenshots here after uploading them to your GitHub repository)*

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.
