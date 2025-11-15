# Frontend - Accounting SaaS Platform

Next.js 15.1 frontend for the Intelligent Accounting Document Processing SaaS platform.

## Tech Stack

- **Framework**: Next.js 15.1 with App Router
- **Language**: TypeScript
- **Styling**: TailwindCSS
- **UI Components**: Radix UI
- **State Management**: Zustand
- **Data Fetching**: React Query (TanStack Query)
- **HTTP Client**: Axios
- **Icons**: Lucide React

## Getting Started

### Prerequisites

- Node.js 20+
- npm or yarn

### Installation

1. Install dependencies:
```bash
npm install
```

2. Configure environment:
```bash
cp src/.env.example .env.local
```

Edit `.env.local`:
```env
NEXT_PUBLIC_API_URL=http://localhost:8000/api
NEXT_PUBLIC_APP_NAME=Accounting SaaS
```

3. Run development server:
```bash
npm run dev
```

Open [http://localhost:3000](http://localhost:3000) in your browser.

## Project Structure

```
src/
├── app/               # Next.js App Router pages
│   ├── layout.tsx     # Root layout
│   ├── page.tsx       # Home page
│   ├── login/         # Login page
│   ├── register/      # Registration page
│   ├── dashboard/     # Dashboard
│   └── ...
├── components/        # Reusable UI components
├── lib/              # Utilities and configurations
│   ├── api.ts        # API client
│   └── utils.ts      # Helper functions
├── store/            # Zustand stores
│   └── auth.ts       # Auth state management
└── types/            # TypeScript type definitions
    └── index.ts      # Global types
```

## Key Features

### Authentication
- Login/Register with Laravel Sanctum
- Token-based authentication
- Protected routes
- Auto token refresh

### Document Management
- Upload documents (PDF, images)
- View document list with filters
- Download documents
- Track processing status

### Review System
- Review low-confidence classifications
- Verify extracted data
- Make corrections
- View review history

### Dashboard
- Real-time statistics
- Document status overview
- Task queue status
- Recent uploads

## API Integration

The app uses a centralized API client (`src/lib/api.ts`) that handles:
- Authentication tokens
- Request/response interceptors
- Error handling
- Type-safe endpoints

Example usage:
```typescript
import api from '@/lib/api';

// Upload document
const result = await api.uploadDocument(file, priority);

// Get documents
const documents = await api.getDocuments({ status: 'completed' });
```

## State Management

Using Zustand for global state:

```typescript
import { useAuthStore } from '@/store/auth';

function MyComponent() {
  const { user, login, logout } = useAuthStore();

  // ...
}
```

## Building for Production

```bash
npm run build
npm start
```

Or use Docker:
```bash
docker build -t accounting-frontend .
docker run -p 3000:3000 accounting-frontend
```

## Environment Variables

| Variable | Description | Default |
|----------|-------------|---------|
| `NEXT_PUBLIC_API_URL` | Laravel API base URL | http://localhost:8000/api |
| `NEXT_PUBLIC_APP_NAME` | Application name | Accounting SaaS |
| `NEXT_PUBLIC_APP_URL` | Frontend URL | http://localhost:3000 |

## Development

### Code Style
- Use TypeScript for type safety
- Follow Next.js app router conventions
- Use Tailwind utility classes for styling
- Keep components small and reusable

### File Naming
- Components: PascalCase (e.g., `DocumentList.tsx`)
- Utilities: camelCase (e.g., `formatDate.ts`)
- Pages: lowercase (e.g., `dashboard/page.tsx`)

## License

Proprietary
