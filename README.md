# PHP E-Commerce with Tailwind CSS

A simple, modern e-commerce website built with PHP and Tailwind CSS.

## Features

- Product listing and browsing
- Shopping cart functionality
- Checkout process
- Responsive design with Tailwind CSS
- Session-based cart management

## Setup Instructions

### 1. Install Dependencies

```bash
npm install
```

### 2. Build Tailwind CSS

```bash
# Build once
npm run build

# Or watch for changes during development
npm run watch
```

### 3. Run PHP Server

```bash
cd public
php -S localhost:8000
```

### 4. Access the Website

Open your browser and visit: `http://localhost:8000`

## Project Structure

```
php-ecommerce/
├── public/                 # Web root directory
│   ├── index.php          # Homepage
│   ├── products.php       # Products listing
│   ├── cart.php           # Shopping cart
│   ├── checkout.php       # Checkout page
│   ├── add-to-cart.php    # Add to cart handler
│   ├── remove-from-cart.php # Remove from cart handler
│   ├── update-cart.php    # Update cart handler
│   ├── process-order.php  # Process order handler
│   ├── order-success.php  # Order success page
│   └── css/
│       └── output.css     # Generated Tailwind CSS
├── includes/              # PHP includes
│   ├── config.php        # Configuration
│   ├── functions.php     # Helper functions
│   ├── header.php        # Header template
│   └── footer.php        # Footer template
├── assets/
│   └── css/
│       └── input.css     # Tailwind source
├── package.json          # NPM dependencies
└── tailwind.config.js    # Tailwind configuration
```

## Development

To make changes:

1. Edit PHP files in `public/` or `includes/`
2. Edit styles in `assets/css/input.css` if needed
3. Run `npm run watch` to auto-compile Tailwind
4. Refresh browser to see changes

## Next Steps

- Add database integration (MySQL/PostgreSQL)
- Implement user authentication
- Add payment gateway integration
- Create admin panel
- Add product search and filtering
- Implement order management system

## Technologies Used

- PHP 7.4+
- Tailwind CSS 3.4
- Session-based cart management
- Unsplash images for product placeholders
