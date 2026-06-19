export type Project = {
  id: string
  title: string
  summary: string
  content: string
  tech: string[]
}

export const projects: Project[] = [
  {
    id: '1',
    title: 'Portfolio Website',
    summary: 'A personal portfolio with Home, About, Projects, and detail pages.',
    content:
      'This project practices Vue Router basics, active navigation links, and a clean SPA layout for a personal website.',
    tech: ['Vue', 'Vue Router', 'CSS']
  },
  {
    id: '2',
    title: 'Blog App',
    summary: 'A mini blog-style app that opens posts by ID from the URL.',
    content:
      'This project focuses on dynamic routing. Each URL loads one detail page and changes the content using the route parameter.',
    tech: ['Dynamic Routes', 'Route Params', 'SPA']
  },
  {
    id: '3',
    title: 'Finance Tracker',
    summary: 'A simple idea for tracking income, expenses, and savings goals.',
    content:
      'This concept would help users organize their money with a dashboard, transaction list, and category summaries.',
    tech: ['Vue', 'Components', 'State']
  }
]
