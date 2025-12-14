# ECOSOUND AI - Environmental Sound Monitoring System

## Overview
ECOSOUND AI is a web-based environmental monitoring application designed to detect, monitor, and record illegal logging activities in forest areas using AI-powered sound classification.

## Features
- Public landing page with information about the system
- Secure authentication system with role-based access control (Admin & Forest Monitor)
- AI sound classification for detecting illegal logging-related sounds
- Real-time monitoring dashboard with live detection feed
- Alert system for high-confidence detections
- Comprehensive reports and analytics
- System settings for configuration management

## Technology Stack
- **Backend**: PHP
- **Frontend**: HTML, CSS (Bootstrap 5), JavaScript
- **Database**: MySQL
- **AI Module**: Python with TensorFlow/PyTorch (external service)

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache or Nginx web server
- Composer (optional, for dependency management)

### Setup Instructions

1. **Clone the repository**
   ```
   git clone <repository-url>
   cd ecoosound-ai
   ```

2. **Database Setup**
   - Create a MySQL database named `ecoosound_ai`
   - Import the schema from `database/schema.sql`
   ```
   mysql -u username -p ecoosound_ai < database/schema.sql
   ```

3. **Configuration**
   - Update database credentials in `config/database.php`
   - Configure AI service URL and API key in `app/services/AIService.php` or environment variables

4. **Web Server Configuration**
   - Point your web server's document root to the project's root directory
   - Ensure URL rewriting is enabled for clean URLs

5. **Default Login Credentials**
   - Admin: admin@ecoosound.ai / admin123
   - Forest Monitor: monitor@ecoosound.ai / monitor123

## Project Structure
```
ecoosound-ai/
├── app/
│   ├── controllers/
│   ├── models/
│   ├── services/
│   └── views/
├── config/
├── database/
├── public/
│   ├── css/
│   ├── js/
│   └── images/
└── uploads/
```

## API Integration
The system integrates with an external AI service for sound classification. The service should expose:
- `/api/classify` - Endpoint for audio classification
- `/api/health` - Endpoint for health checks

## Security Considerations
- All user passwords are hashed using bcrypt
- Sessions are managed securely
- Input validation and sanitization are implemented
- SQL injection prevention through prepared statements

## Contributing
1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a pull request

## License
This project is licensed under the MIT License - see the LICENSE file for details.

## Support
For support, contact the development team at support@ecoosound.ai