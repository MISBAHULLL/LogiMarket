/**
 * Email Verification Page
 * 
 * OTP-based email verification with:
 * - 6-digit code input
 * - Resend functionality
 * - Countdown timer
 * - Auto-submit on complete
 */

import { FormEvent, useState, useEffect } from 'react'
import { Head, useForm } from '@inertiajs/react'
import GuestLayout from '@/Layouts/GuestLayout'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'

interface VerifyEmailProps {
  email: string
}

export default function VerifyEmail({ email }: VerifyEmailProps) {
  const [countdown, setCountdown] = useState(60)
  const [canResend, setCanResend] = useState(false)

  const { data, setData, post, processing } = useForm({
    email: email,
    code: '',
  })

  // Countdown timer for resend button
  useEffect(() => {
    if (countdown > 0) {
      const timer = setTimeout(() => setCountdown(countdown - 1), 1000)
      return () => clearTimeout(timer)
    } else {
      setCanResend(true)
    }
  }, [countdown])

  // Handle verification submission
  const submit = (e: FormEvent) => {
    e.preventDefault()

    post('/verify-email')
  }

  // Handle resend OTP
  const handleResend = () => {
    post('/resend-verification', {
      data: { email },
      onSuccess: () => {
        setCountdown(60)
        setCanResend(false)
      },
    })
  }

  return (
    <GuestLayout>
      <Head title="Verify Email" />
      <Card className="w-full max-w-md">
          <CardHeader className="space-y-1 text-center">
            <div className="mx-auto w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mb-4">
              <span className="text-2xl">📧</span>
            </div>
            <CardTitle className="text-2xl font-bold">
              Verify Your Email
            </CardTitle>
            <CardDescription>
              We've sent a 6-digit code to<br />
              <span className="font-medium text-foreground">{email}</span>
            </CardDescription>
          </CardHeader>

          <CardContent className="space-y-4">
            <form onSubmit={submit} className="space-y-4">
              {/* OTP Input */}
              <div className="space-y-2">
                <Label htmlFor="code" className="text-center block">
                  Enter Verification Code
                </Label>
                <Input
                  id="code"
                  type="text"
                  name="code"
                  value={data.code}
                  placeholder="000000"
                  maxLength={6}
                  onChange={(e) => setData('code', e.target.value.replace(/\D/g, ''))}
                  className="text-center text-2xl tracking-widest font-mono"
                  required
                  autoFocus
                />
                <p className="text-xs text-center text-muted-foreground">
                  Code expires in 15 minutes
                </p>
              </div>

              {/* Submit Button */}
              <Button
                type="submit"
                className="w-full"
                disabled={processing || data.code.length !== 6}
              >
                {processing ? 'Verifying...' : 'Verify Email'}
              </Button>
            </form>

            {/* Resend Button */}
            <div className="text-center">
              <p className="text-sm text-muted-foreground mb-2">
                Didn't receive the code?
              </p>
              <Button
                type="button"
                variant="ghost"
                onClick={handleResend}
                disabled={!canResend || processing}
              >
                {canResend ? 'Resend Code' : `Resend in ${countdown}s`}
              </Button>
            </div>
          </CardContent>
        </Card>
    </GuestLayout>
  )
}
