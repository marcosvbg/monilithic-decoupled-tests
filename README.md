# Comparação de Arquiteturas de Software: Monolítica, Desacoplada e Integrada  
# Comparison of Software Architectures: Monolithic, Decoupled, and Integrated  

---  

## 📖 Descrição do Trabalho (PT)  
Este repositório contém os **projetos, banco de dados e scripts de teste** utilizados no Trabalho de Conclusão de Curso (TCC), cujo objetivo foi analisar e comparar o desempenho de diferentes arquiteturas de software — **Monolítica (SSR)**, **Desacoplada (CSR)** e **Integrada (Frontend + Backend)** — em cenários de carga e métricas de experiência do usuário.  

### 📖 Project Description (EN)  
This repository contains the **projects, database scripts, and testing scenarios** used in a Computer Science thesis, aiming to analyze and compare the performance of different software architectures — **Monolithic (SSR)**, **Decoupled (CSR)**, and **Integrated (Frontend + Backend)** — under load testing and user experience metrics.  

---  

## 🗂 Estrutura do Repositório (PT)  
- `/ecom-mono/` → Código da aplicação monolitica
- `/ecom-dec/backend/` → Código do backend da aplicação desacoplada  
- `/ecom-dec/frontend/` → Código do frontend da aplicação desacoplada 
- `/database/` → Scripts SQL para criação e povoamento do banco de dados  
- `/tests/` → Scripts e cenários de teste utilizados no K6  
- `/results/` → Resultados dos testes  

### 🗂 Repository Structure (EN)  
- `/ecom-mono/` → Monolithic source code
- `/ecom-dec/backend/` → Backend decoupled source code  
- `/ecom-dec/frontend/` → Frontend decoupled source code  
- `/database/` → SQL scripts for database setup and seeding  
- `/tests/` → Load testing scripts and scenarios for K6  
- `/results/` → Testing results  

---  

## ⚙️ Requisitos (PT)   
- **PHP 8.4**, **Nginx 1.27** e **MariaDB 11.4**  
- **Node.js / NPM** para o frontend desacoplado  
- **K6** para execução dos testes de carga  

### ⚙️ Requirements (EN)   
- **PHP 8.4**, **Nginx 1.27**, and **MariaDB 11.4**  
- **Node.js / NPM** for the decoupled frontend  
- **K6** for load testing  

---  

## 📊 Resultados (PT)  
Os resultados obtidos mostraram que:  
- O **monolítico** tem menor latência, mas limita a escalabilidade.  
- O **desacoplado** é mais flexível e modular, porém consome mais recursos e exige escalabilidade horizontal.  
- O **integrado** apresentou melhor equilíbrio entre consumo de recursos e desempenho em cenários com infraestrutura limitada.  

### 📊 Results (EN)  
The results showed that:  
- The **monolithic** model achieved lower latency but limited scalability.  
- The **decoupled** model offered more flexibility and modularity, but with higher resource consumption and average latency, requiring horizontal scaling.  
- The **integrated** model achieved the best balance between performance and resource usage, being a viable alternative in limited infrastructure scenarios.  

---  

## 📌 Observação (PT)  
Este repositório foi criado para fins acadêmicos como parte de um Trabalho de Conclusão de Curso.  

### 📌 Notes (EN)  
This repository was created for academic purposes as part of a final undergraduate thesis project.  
