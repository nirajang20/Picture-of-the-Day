# Picture of the Day

A beautiful, responsive web application that displays NASA's Astronomy Picture of the Day (APOD). This project uses a PHP backend to securely handle API requests and a vanilla JavaScript frontend for a smooth user experience.

## Features

- **Daily Astronomy Image**: Fetches and displays the high-definition image of the day from NASA.
- **Detailed Info**: Shows the title, date, and a detailed explanation of the cosmic phenomenon.
- **Interactive UI**:
  - Toggle button to show/hide the description.
  - Smooth loading animations and transitions.
  - Responsive design that looks great on desktop and mobile.
- **Error Handling**: Gracefully handles API errors or non-image media types (e.g., videos).
- **Secure API Usage**: Uses a PHP proxy (`api.php`) to keep your NASA API key hidden from the client-side code.

## Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Backend**: PHP (cURL used for API requests)
- **API**: [NASA APOD API](https://api.nasa.gov/)
- **Fonts**: Google Fonts (Playfair Display, Poppins)

## Prerequisites

- A web server with PHP support (e.g., Apache, Nginx, or PHP's built-in server).
- A NASA API Key. You can get one for free at [api.nasa.gov](https://api.nasa.gov/).

## Installation & Setup

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/yourusername/picture-of-the-day.git
    cd picture-of-the-day
    ```

2.  **Configure the API Key:**
    - Open `api.php` in a text editor.
    - Locate the line:
      ```php
      $apiKey = 'USE YOUR API KEY HERE';
      ```
    - Replace `'USE YOUR API KEY HERE'` with your actual NASA API key.

3.  **Run the Application:**
    - If you have PHP installed locally, you can use the built-in server:
      ```bash
      php -S localhost:8000
      ```
    - Open your browser and navigate to `http://localhost:8000`.

    *Alternatively, place the project files in the public directory of your web server (e.g., `htdocs` for XAMPP or `/var/www/html` for Apache).*

## Project Structure

- `index.html`: The main frontend file containing the structure, styles, and client-side logic.
- `api.php`: The backend script that acts as a proxy to fetch data from NASA's API.

## License

This project is open source and available under the [MIT License](LICENSE).

## Credits

- **Images & Data**: [NASA Astronomy Picture of the Day](https://apod.nasa.gov/apod/astropix.html)
- **Developer**: [NirajanG](https://www.nirajang.com.np)
