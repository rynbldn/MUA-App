import homepage from "./index.html";

const server = Bun.serve({
  port: 3000,
  routes: {
    "/": homepage,
  },
});

console.log(`Aplikasi MUA berjalan di ${server.url}`);
