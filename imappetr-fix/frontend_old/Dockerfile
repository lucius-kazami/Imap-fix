FROM node:16.20-alpine.3.18 AS build-stage

RUN apt-get update

ENV APP_ROOT /src

WORKDIR ${APP_ROOT}

COPY package.json ./

RUN npm install

COPY .. .

RUN npm run build


FROM node:16.20-alpine3.18 AS dev-stage


ENV APP_ROOT /src

WORKDIR ${APP_ROOT}

RUN npm install yarn


COPY package.json ./
RUN apk update && apk add --no-cache python3 make g++
RUN yarn install

COPY .. .
CMD ["yarn run dev"]

FROM nginx AS production-stage

COPY --from=build-stage /src/dist /usr/share/nginx/html

EXPOSE 80

CMD ["nginx", "-g", "daemon off;"]