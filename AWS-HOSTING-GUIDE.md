# AWS Hosting Guide for State of Colorado

## Overview

For State of Colorado hosting requirements, you have several secure options. Since you already have a domain in Route 53, here are the recommended approaches:

---

## 🏆 RECOMMENDED: CloudFront + S3 + Route 53

### Why This Approach?

✅ **Security Benefits:**
- CloudFront provides DDoS protection (AWS Shield Standard included)
- S3 buckets can be private (only accessible via CloudFront)
- Automatic SSL/TLS certificates via AWS Certificate Manager (ACM)
- WAF (Web Application Firewall) integration available
- CloudFront Origin Shield for additional caching security

✅ **Performance:**
- Global CDN with edge locations worldwide
- Fast content delivery
- Automatic compression and optimization

✅ **Compliance:**
- AWS meets FedRAMP, SOC 2, HIPAA requirements
- Can use AWS GovCloud for additional compliance if needed

✅ **Cost-Effective:**
- S3 storage: ~$0.023/GB/month
- CloudFront: ~$0.085/GB for first 10TB
- Route 53: ~$0.50/hosted zone + $0.40/million queries
- **Total: ~$5-50/month for typical state website**

---

## 📋 Setup Process: CloudFront + S3

### Step 1: Create S3 Bucket

```bash
# Using AWS CLI
aws s3 mb s3://cddhdb-website --region us-east-1

# Configure for static website hosting
aws s3 website s3://cddhdb-website \
  --index-document index.html \
  --error-document index.html
```

**S3 Bucket Configuration:**
- **Bucket Name**: `cddhdb-website` (or your preferred name)
- **Region**: `us-east-1` (or your preferred region)
- **Block Public Access**: **ENABLE** (CloudFront will access via Origin Access Control)
- **Versioning**: Enable for backup/rollback
- **Encryption**: Enable server-side encryption (SSE-S3 or SSE-KMS)

### Step 2: Upload Site Files

```bash
# Upload staging-site folder to S3
cd staging-site
aws s3 sync . s3://cddhdb-website --delete

# Or use AWS Console: Upload folder via web interface
```

### Step 3: Create Origin Access Control (OAC)

**In AWS Console:**
1. Go to **CloudFront** > **Origin Access Control**
2. Create new OAC
3. Name: `cddhdb-oac`
4. Signing behavior: `Sign requests`
5. Save

### Step 4: Request SSL Certificate (ACM)

**In AWS Console:**
1. Go to **Certificate Manager** (ACM)
2. Request certificate
3. Domain: `cddhdb.state.co.us` (or your domain)
4. Validation: DNS validation (use Route 53)
5. Region: **Must be in `us-east-1` for CloudFront**

### Step 5: Create CloudFront Distribution

**In AWS Console:**
1. Go to **CloudFront** > **Create Distribution**
2. **Origin Settings:**
   - Origin domain: `cddhdb-website.s3.us-east-1.amazonaws.com`
   - Origin access: **Origin Access Control**
   - Select the OAC created in Step 3
   - Name: `cddhdb-origin`

3. **Default Cache Behavior:**
   - Viewer protocol policy: **Redirect HTTP to HTTPS**
   - Allowed HTTP methods: `GET, HEAD, OPTIONS`
   - Cache policy: `CachingOptimized` or `CachingDisabled` (for testing)
   - Compress objects: **Yes**

4. **Distribution Settings:**
   - Alternate domain names (CNAMEs): `cddhdb.state.co.us`
   - SSL certificate: Select certificate from Step 4
   - Default root object: `index.html`
   - Price class: `Use all edge locations` (or `Use only North America` to save)

5. **Security:**
   - AWS WAF: Enable (optional but recommended)
   - Shield: Standard (included, provides DDoS protection)

6. **Create Distribution**

### Step 6: Update S3 Bucket Policy

After creating CloudFront distribution, update S3 bucket policy:

```json
{
  "Version": "2012-10-17",
  "Statement": [
    {
      "Sid": "AllowCloudFrontServicePrincipal",
      "Effect": "Allow",
      "Principal": {
        "Service": "cloudfront.amazonaws.com"
      },
      "Action": "s3:GetObject",
      "Resource": "arn:aws:s3:::cddhdb-website/*",
      "Condition": {
        "StringEquals": {
          "AWS:SourceArn": "arn:aws:cloudfront::ACCOUNT_ID:distribution/DISTRIBUTION_ID"
        }
      }
    }
  ]
}
```

Replace:
- `ACCOUNT_ID`: Your AWS account ID
- `DISTRIBUTION_ID`: Your CloudFront distribution ID

### Step 7: Configure Route 53

**In AWS Console:**
1. Go to **Route 53** > **Hosted Zones**
2. Select your domain
3. Create record:
   - **Record name**: `cddhdb` (or `@` for root domain)
   - **Record type**: `A` (or `AAAA` for IPv6)
   - **Alias**: **Yes**
   - **Alias target**: Select your CloudFront distribution
   - **Routing policy**: `Simple routing`
   - **TTL**: `300` (5 minutes)

### Step 8: Wait for Deployment

- CloudFront distribution takes **15-20 minutes** to deploy
- DNS propagation: **5-60 minutes** (usually faster with Route 53)

---

## 🔒 Security Best Practices for State of Colorado

### 1. Enable AWS WAF (Web Application Firewall)

**In CloudFront Console:**
1. Go to your distribution
2. **Security** tab > **AWS WAF**
3. Create or attach WAF web ACL
4. Recommended rules:
   - AWS Managed Rules: Core rule set
   - AWS Managed Rules: Known bad inputs
   - Rate limiting (if needed)

**Cost**: ~$5/month + $1 per million requests

### 2. Enable CloudFront Logging

**For compliance and monitoring:**
1. Create S3 bucket for logs: `cddhdb-cloudfront-logs`
2. In CloudFront distribution > **General** tab
3. Edit > **Standard logging**: Enable
4. Log bucket: `cddhdb-cloudfront-logs`
5. Log prefix: `cloudfront/`

### 3. Enable S3 Versioning

**For backup and rollback:**
```bash
aws s3api put-bucket-versioning \
  --bucket cddhdb-website \
  --versioning-configuration Status=Enabled
```

### 4. Enable S3 Lifecycle Policies

**For cost optimization:**
- Move old versions to Glacier after 90 days
- Delete old versions after 1 year

### 5. Enable CloudTrail

**For audit logging:**
1. Go to **CloudTrail** > **Trails**
2. Create trail
3. Log all S3 and CloudFront API calls
4. Store logs in separate S3 bucket

### 6. Enable AWS Config

**For compliance monitoring:**
1. Go to **AWS Config**
2. Enable configuration recorder
3. Track S3 bucket policies, CloudFront settings

### 7. Set Up CloudWatch Alarms

**Monitor:**
- CloudFront 4xx/5xx errors
- S3 bucket access
- Distribution status

---

## 🏛️ State of Colorado Specific Requirements

### Compliance Considerations:

1. **FedRAMP Compliance**
   - AWS GovCloud (US) available if required
   - Standard AWS regions also FedRAMP authorized

2. **Data Residency**
   - Ensure S3 bucket is in US region
   - CloudFront edge locations are global (data cached, not stored)

3. **Access Control**
   - Use IAM roles/policies for access
   - Enable MFA for all AWS console access
   - Use AWS Organizations for account management

4. **Backup & Disaster Recovery**
   - S3 versioning enabled
   - Cross-region replication (optional)
   - Regular backups to separate S3 bucket

5. **Monitoring & Logging**
   - CloudWatch for metrics
   - CloudFront access logs
   - CloudTrail for API audit logs

---

## 📊 Alternative Options

### Option 2: AWS Amplify (Easier Setup)

**Pros:**
- Simpler setup (Git-based deployment)
- Automatic SSL
- Built-in CI/CD
- Good for static sites

**Cons:**
- Less control over infrastructure
- May not meet all state requirements

**Setup:**
```bash
npm install -g @aws-amplify/cli
amplify init
amplify add hosting
amplify publish
```

### Option 3: Stay on Netlify (If Compliant)

**If Netlify meets state requirements:**
- Already set up and working
- Easy to use
- Good performance
- **Check**: Does Netlify meet state security/compliance requirements?

**To use with Route 53:**
1. In Netlify: Add custom domain
2. Get Netlify DNS nameservers
3. In Route 53: Update nameservers or create CNAME

---

## 💰 Cost Estimate

### CloudFront + S3 + Route 53 (Monthly):

**Small State Website (10GB traffic/month):**
- S3 storage (1GB): $0.023
- S3 requests (100K): $0.004
- CloudFront data transfer (10GB): $0.85
- CloudFront requests (1M): $0.0075
- Route 53 hosted zone: $0.50
- Route 53 queries (100K): $0.04
- **Total: ~$1.50/month**

**Medium State Website (100GB traffic/month):**
- S3 storage (5GB): $0.115
- S3 requests (1M): $0.04
- CloudFront data transfer (100GB): $8.50
- CloudFront requests (10M): $0.075
- Route 53: $0.50
- Route 53 queries (1M): $0.40
- **Total: ~$9.50/month**

**With WAF:**
- Add ~$5/month + $1 per million requests

---

## 🚀 Deployment Workflow

### Initial Setup:
1. Create S3 bucket
2. Upload site files
3. Create CloudFront distribution
4. Configure Route 53
5. Wait for deployment

### Ongoing Updates:
```bash
# Update site files
cd staging-site
aws s3 sync . s3://cddhdb-website --delete

# Invalidate CloudFront cache (if needed)
aws cloudfront create-invalidation \
  --distribution-id DISTRIBUTION_ID \
  --paths "/*"
```

### Automated Deployment (Optional):
- Use GitHub Actions or AWS CodePipeline
- Auto-deploy on git push
- Auto-invalidate CloudFront cache

---

## ✅ Checklist for State of Colorado

- [ ] S3 bucket created with encryption enabled
- [ ] CloudFront distribution created with HTTPS only
- [ ] SSL certificate from ACM
- [ ] Route 53 configured with CloudFront alias
- [ ] AWS WAF enabled (if required)
- [ ] CloudFront logging enabled
- [ ] S3 versioning enabled
- [ ] CloudTrail enabled for audit logs
- [ ] IAM policies configured for access control
- [ ] CloudWatch alarms set up
- [ ] Backup strategy in place
- [ ] Documentation for state IT team
- [ ] Compliance review completed

---

## 📞 Next Steps

1. **Confirm State Requirements:**
   - Ask state IT: Do they require AWS GovCloud?
   - What compliance standards are needed?
   - Any specific security requirements?

2. **Get AWS Access:**
   - State AWS account or create new account
   - IAM user with appropriate permissions
   - MFA enabled

3. **Set Up Infrastructure:**
   - Follow steps above
   - Test thoroughly
   - Document everything

4. **Migration:**
   - Upload current site to S3
   - Configure CloudFront
   - Update DNS
   - Monitor for issues

---

## 🔗 Useful AWS Resources

- **AWS Well-Architected Framework**: Security best practices
- **AWS Compliance Programs**: FedRAMP, SOC 2, etc.
- **AWS GovCloud**: For additional compliance needs
- **AWS Support**: Business or Enterprise support for state contracts

---

**Recommendation**: Use **CloudFront + S3 + Route 53** for best security, performance, and compliance with state requirements.




