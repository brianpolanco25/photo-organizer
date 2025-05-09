from pydantic import BaseModel, Field
from typing import Optional
from datetime import datetime

class ItemBase(BaseModel):
    name: str
    description: Optional[str] = None
    price: float = Field(gt=0)
    
class ItemCreate(ItemBase):
    pass

class Item(ItemBase):
    id: str
    created_at: datetime = Field(default_factory=datetime.utcnow)
    
    class Config:
        json_schema_extra = {
            "example": {
                "id": "507f1f77bcf86cd799439011",
                "name": "Sample Item",
                "description": "This is a sample item",
                "price": 29.99,
                "created_at": "2025-05-09T10:00:00"
            }
        }
