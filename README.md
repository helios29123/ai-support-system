# AI Customer Support & Ticket System

***

## Overview
This project is a web-based customer support system built with:
- Yii2 (Backend)
- MySQL (Database)
- n8n (Automation)
- Docker + Ngnix (Deployment)
- Github Actions (CI/CD)

---

## Goal
- Learn Yii2 Framework (MVC, RBAC, REST API)
- Practice Data Struture & Algorithms in real use cases
- Integrate basic AI chatbot
- Build automation workflows with n8n
- Apply Git workflows & CI/CD 
- Deploy a production-ready system

---

## Core Features (MVP)

### User
- Register / Login
- Create support ticket
- Chat with basic AI bot
### Admin
- View all tickets
- Update ticket status (open/ pending/ closed)

---

## Database Design (v1)

### users
- id 
- username 
- password
- role (user/ admin)

### ticket
- id 
- user_id (FK)
- title
- content
- status

### messages
- id 
- user_id (FK)
- message
- response

--- 

## Planned DSA Usage
- Search tickets -> optimize queries/ indexing 
- Suggest similar questions -> string matching
- Ticket priority -> queue/ priority queue

--- 

## Architecture

Frontend (basic UI)
↓
Yii2 Backend (Restful API)
↓
MySQL

Additional services:
- Chatbot Service
- n8n (automation)

--- 

## Git Workflow

Branches:
- main -> production
- develop -> development
- feature/* -> new features
- bugfix/* -> fixes

--- 

## Development Roadmap

### Phase 1
- Setup Yii2 project
- Auth System
- CRUD ticket
### Phase 2
- Admin Dashboard
- Search & filter
### Phase 3
- Basic Chatbot (rule-based)
### Phase 4
- n8n integration (email, notification)
### Phase 5
- Docker + Nginx
### Phase 6
- CI/CD with Github Actions

--- 

## Deployment Plan
- Docker Compose (PHP, MySQL, Nginx)
- Reverse proxy with Nginx

--- 

## Future Improvements
- AI chatbot (API integration)
- Realtime chat (WebSocket)
- Redis caching
- Microservices architecture

--- 

## Note
- This project is built for learning purposes but follow production practices.
- Focus on clean architecture and incremental development.

---

## Current Progress

[ ] Setup project
[ ] Auth System
[ ] Ticket CRUD
[ ] Chatbot v1
[ ] n8n integration
[ ] Docker setup
[ ] CI/CD pipeline
