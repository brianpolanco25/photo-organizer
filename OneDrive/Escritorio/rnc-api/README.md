# FastAPI MongoDB API

A RESTful API built with FastAPI and MongoDB, containerized with Docker.

## Features

- FastAPI REST API
- MongoDB integration
- Docker containerization
- Basic CRUD operations
- Pydantic models for data validation

## Getting Started

### Prerequisites

- Docker
- Docker Compose

### Running the Application

1. Clone the repository
2. Navigate to the project directory
3. Run the following command:

```bash
docker-compose up --build
```

The API will be available at http://localhost:8000

### API Documentation

Once the application is running, you can access:
- Swagger UI documentation: http://localhost:8000/docs
- ReDoc documentation: http://localhost:8000/redoc

## API Endpoints

- `GET /`: Welcome message
- `POST /items/`: Create a new item
- `GET /items/`: List all items
- `GET /items/{item_id}`: Get a specific item
- `DELETE /items/{item_id}`: Delete an item
