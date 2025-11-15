"use client"

import { motion } from "framer-motion"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { Button } from "@/components/ui/button"
import { Badge } from "@/components/ui/badge"
import { Progress } from "@/components/ui/progress"
import {
  FileText,
  TrendingUp,
  Clock,
  CheckCircle2,
  AlertTriangle,
  Upload,
  ArrowUp,
  ArrowDown,
  Activity,
} from "lucide-react"
import Link from "next/link"

const container = {
  hidden: { opacity: 0 },
  show: {
    opacity: 1,
    transition: {
      staggerChildren: 0.1
    }
  }
}

const item = {
  hidden: { opacity: 0, y: 20 },
  show: { opacity: 1, y: 0 }
}

export default function DashboardPage() {
  const stats = [
    {
      title: "Total Documents",
      value: "1,429",
      change: "+12.5%",
      trend: "up",
      icon: FileText,
      color: "blue",
    },
    {
      title: "Processing",
      value: "24",
      change: "-8%",
      trend: "down",
      icon: Clock,
      color: "yellow",
    },
    {
      title: "Completed Today",
      value: "89",
      change: "+23%",
      trend: "up",
      icon: CheckCircle2,
      color: "green",
    },
    {
      title: "Needs Review",
      value: "5",
      change: "+2",
      trend: "up",
      icon: AlertTriangle,
      color: "red",
    },
  ]

  const recentTasks = [
    {
      id: 1,
      filename: "Invoice_ACM_2024_001.pdf",
      type: "invoice",
      status: "completed",
      confidence: 0.95,
      amount: "$1,250.00",
      time: "2 mins ago",
    },
    {
      id: 2,
      filename: "Receipt_Office_Supplies.jpg",
      type: "receipt",
      status: "review",
      confidence: 0.68,
      amount: "$89.99",
      time: "15 mins ago",
    },
    {
      id: 3,
      filename: "Bank_Statement_Jan_2024.pdf",
      type: "bank_statement",
      status: "processing",
      confidence: null,
      amount: "-",
      time: "23 mins ago",
    },
    {
      id: 4,
      filename: "Payroll_Report_Q1.xlsx",
      type: "payroll",
      status: "completed",
      confidence: 0.92,
      amount: "$45,230.00",
      time: "1 hour ago",
    },
    {
      id: 5,
      filename: "Expense_Report_Travel.pdf",
      type: "expense_report",
      status: "completed",
      confidence: 0.88,
      amount: "$2,450.00",
      time: "2 hours ago",
    },
  ]

  const getStatusColor = (status: string) => {
    switch (status) {
      case "completed":
        return "success"
      case "processing":
        return "info"
      case "review":
        return "warning"
      case "failed":
        return "error"
      default:
        return "secondary"
    }
  }

  return (
    <div className="p-6 space-y-6">
      {/* Header */}
      <motion.div
        initial={{ opacity: 0, y: -20 }}
        animate={{ opacity: 1, y: 0 }}
        className="flex flex-col sm:flex-row sm:items-center sm:justify-between"
      >
        <div>
          <h1 className="text-3xl font-bold text-gray-900">Dashboard</h1>
          <p className="text-gray-500 mt-1">Welcome back! Here's what's happening today.</p>
        </div>
        <Link href="/app/upload">
          <Button size="lg" className="mt-4 sm:mt-0">
            <Upload className="mr-2 h-4 w-4" />
            Upload Document
          </Button>
        </Link>
      </motion.div>

      {/* Stats Grid */}
      <motion.div
        variants={container}
        initial="hidden"
        animate="show"
        className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6"
      >
        {stats.map((stat, index) => {
          const Icon = stat.icon
          const colorClasses = {
            blue: "bg-blue-100 text-blue-600",
            yellow: "bg-yellow-100 text-yellow-600",
            green: "bg-green-100 text-green-600",
            red: "bg-red-100 text-red-600",
          }[stat.color]

          return (
            <motion.div key={stat.title} variants={item}>
              <Card className="hover:shadow-lg transition-shadow">
                <CardContent className="p-6">
                  <div className="flex items-start justify-between">
                    <div>
                      <p className="text-sm font-medium text-gray-600">{stat.title}</p>
                      <p className="text-3xl font-bold text-gray-900 mt-2">{stat.value}</p>
                    </div>
                    <div className={`p-3 rounded-lg ${colorClasses}`}>
                      <Icon className="h-6 w-6" />
                    </div>
                  </div>
                  <div className="flex items-center mt-4">
                    {stat.trend === "up" ? (
                      <ArrowUp className="h-4 w-4 text-green-600 mr-1" />
                    ) : (
                      <ArrowDown className="h-4 w-4 text-red-600 mr-1" />
                    )}
                    <span
                      className={`text-sm font-medium ${
                        stat.trend === "up" ? "text-green-600" : "text-red-600"
                      }`}
                    >
                      {stat.change}
                    </span>
                    <span className="text-sm text-gray-500 ml-2">vs last month</span>
                  </div>
                </CardContent>
              </Card>
            </motion.div>
          )
        })}
      </motion.div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {/* Recent Tasks */}
        <motion.div
          initial={{ opacity: 0, x: -20 }}
          animate={{ opacity: 1, x: 0 }}
          transition={{ delay: 0.2 }}
          className="lg:col-span-2"
        >
          <Card>
            <CardHeader>
              <div className="flex items-center justify-between">
                <div>
                  <CardTitle>Recent Tasks</CardTitle>
                  <CardDescription>Latest document processing activity</CardDescription>
                </div>
                <Link href="/app/tasks">
                  <Button variant="outline" size="sm">
                    View All
                  </Button>
                </Link>
              </div>
            </CardHeader>
            <CardContent>
              <div className="space-y-4">
                {recentTasks.map((task) => (
                  <motion.div
                    key={task.id}
                    initial={{ opacity: 0, x: -10 }}
                    animate={{ opacity: 1, x: 0 }}
                    transition={{ delay: task.id * 0.05 }}
                    className="flex items-center justify-between p-4 rounded-lg border hover:bg-gray-50 transition-colors cursor-pointer"
                  >
                    <div className="flex items-center flex-1 min-w-0">
                      <div className="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <FileText className="h-5 w-5 text-blue-600" />
                      </div>
                      <div className="ml-4 flex-1 min-w-0">
                        <p className="text-sm font-medium text-gray-900 truncate">
                          {task.filename}
                        </p>
                        <div className="flex items-center space-x-2 mt-1">
                          <Badge variant="secondary" className="text-xs">
                            {task.type.replace("_", " ")}
                          </Badge>
                          <span className="text-xs text-gray-500">{task.time}</span>
                        </div>
                      </div>
                    </div>
                    <div className="flex items-center space-x-4 ml-4">
                      {task.confidence && (
                        <div className="text-right">
                          <p className="text-sm font-medium text-gray-900">{task.amount}</p>
                          <p className="text-xs text-gray-500">{(task.confidence * 100).toFixed(0)}% confident</p>
                        </div>
                      )}
                      <Badge variant={getStatusColor(task.status) as any}>
                        {task.status}
                      </Badge>
                    </div>
                  </motion.div>
                ))}
              </div>
            </CardContent>
          </Card>
        </motion.div>

        {/* Right Column */}
        <div className="space-y-6">
          {/* Processing Stats */}
          <motion.div
            initial={{ opacity: 0, x: 20 }}
            animate={{ opacity: 1, x: 0 }}
            transition={{ delay: 0.3 }}
          >
            <Card>
              <CardHeader>
                <CardTitle>Processing Stats</CardTitle>
                <CardDescription>System performance metrics</CardDescription>
              </CardHeader>
              <CardContent className="space-y-4">
                <div>
                  <div className="flex items-center justify-between mb-2">
                    <span className="text-sm font-medium">Accuracy Rate</span>
                    <span className="text-sm font-bold text-green-600">98.5%</span>
                  </div>
                  <Progress value={98.5} className="h-2" />
                </div>
                <div>
                  <div className="flex items-center justify-between mb-2">
                    <span className="text-sm font-medium">Avg. Processing Time</span>
                    <span className="text-sm font-bold">2.3s</span>
                  </div>
                  <Progress value={75} className="h-2" />
                </div>
                <div>
                  <div className="flex items-center justify-between mb-2">
                    <span className="text-sm font-medium">Queue Health</span>
                    <span className="text-sm font-bold text-blue-600">Excellent</span>
                  </div>
                  <Progress value={95} className="h-2" />
                </div>
              </CardContent>
            </Card>
          </motion.div>

          {/* Quick Actions */}
          <motion.div
            initial={{ opacity: 0, x: 20 }}
            animate={{ opacity: 1, x: 0 }}
            transition={{ delay: 0.4 }}
          >
            <Card>
              <CardHeader>
                <CardTitle>Quick Actions</CardTitle>
              </CardHeader>
              <CardContent className="space-y-2">
                <Link href="/app/upload">
                  <Button variant="outline" className="w-full justify-start">
                    <Upload className="mr-2 h-4 w-4" />
                    Upload Document
                  </Button>
                </Link>
                <Link href="/app/review">
                  <Button variant="outline" className="w-full justify-start">
                    <CheckCircle2 className="mr-2 h-4 w-4" />
                    Review Queue
                  </Button>
                </Link>
                <Link href="/app/tasks">
                  <Button variant="outline" className="w-full justify-start">
                    <Activity className="mr-2 h-4 w-4" />
                    View All Tasks
                  </Button>
                </Link>
              </CardContent>
            </Card>
          </motion.div>
        </div>
      </div>
    </div>
  )
}
