# === Stage 1: Сборка для продакшна ===
FROM node:18-alpine AS build-stage

ENV APP_ROOT /src
WORKDIR ${APP_ROOT}

COPY package.json ./
# Если используешь npm:
RUN npm install

COPY . .
RUN npm run build


# === Stage 2: Режим разработки (dev-stage) ===
FROM node:18-alpine AS dev-stage

ENV APP_ROOT /src
WORKDIR ${APP_ROOT}

COPY package.json ./
RUN npm install

COPY . .
# Vite по умолчанию запускается через npm run dev
CMD ["npm", "run", "dev"]


# === Stage 3: Продакшн сервер (Nginx) ===
FROM nginx:stable-alpine AS production-stage

# Vite по умолчанию собирает проект в папку dist
COPY --from=build-stage /src/dist /usr/share/nginx/html

EXPOSE 80

CMD ["nginx", "-g", "daemon off;"]