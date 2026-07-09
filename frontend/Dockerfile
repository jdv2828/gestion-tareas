FROM node:20-alpine

WORKDIR /app

# Copiar primero solo package.json para cachear capa de
# dependencias. Si package.json no cambia, Docker volverá a usar
# la capa cacheada en builds posteriores.
COPY package*.json ./
RUN npm install

# Copiar el resto del código fuente
COPY . .

EXPOSE 5173

CMD ["npm", "run", "dev", "--", "--host", "0.0.0.0"]